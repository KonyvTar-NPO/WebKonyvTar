<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\KonyvtarApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $credentials['email'].'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Túl sok sikertelen próbálkozás. Próbáld újra {$seconds} másodperc múlva.",
            ]);
        }

        try {
            // The API only lets active accounts in and answers with a token + user.
            $json = $this->api->post('auth/login', $credentials);
        } catch (ValidationException $e) {
            RateLimiter::hit($throttleKey);

            throw $e;
        }

        RateLimiter::clear($throttleKey);

        $this->api->startSession($json);

        return redirect()->intended('/')
            ->with('status', 'Üdv újra, '.session('api_user.first_name').'!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->api->endSession();

        return redirect('/')->with('status', 'Sikeresen kijelentkezett!');
    }
}
