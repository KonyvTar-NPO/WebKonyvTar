<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\KonyvtarApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OtpLoginController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    /** Step 1: ask the API to email a one-time code. Same response whether or not the account exists. */
    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email']]);
        $email = Str::lower(trim($data['email']));

        $key = 'otp-send:'.$email;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'email' => 'Túl sok kódkérés. Próbáld újra később.',
            ]);
        }
        RateLimiter::hit($key, 600);

        $this->api->post('auth/otp/request', ['email' => $email]);

        // otp_email makes the login dialog show the "enter code" step
        return back()
            ->with('otp_email', $email)
            ->withInput(['_form' => 'login']);
    }

    /** Step 2: the API checks the code and returns a token. */
    public function verify(Request $request): RedirectResponse
    {
        $email = Str::lower(trim((string) $request->input('email')));

        // Keep the "enter code" step visible if anything below fails;
        // it is forgotten again on success.
        $request->session()->flash('otp_email', $email);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
        ]);

        // Limited per email (not per IP) so a 6 digit code can't be brute forced from many IPs
        $key = 'otp-verify:'.$email;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Túl sok hibás kísérlet. Kérj új kódot később.',
            ]);
        }

        try {
            $json = $this->api->post('auth/otp/verify', [
                'email' => $email,
                'code' => $data['code'],
            ]);
        } catch (ValidationException $e) {
            RateLimiter::hit($key, 600);

            throw $e;
        }

        RateLimiter::clear($key);
        $request->session()->forget('otp_email');

        $this->api->startSession($json);

        return redirect()->intended('/')
            ->with('status', 'Üdv újra, '.session('api_user.first_name').'!');
    }
}
