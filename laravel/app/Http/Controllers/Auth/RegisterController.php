<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\KonyvtarApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        // Validation (unique email, password rules, GDPR) is done by the API;
        // its 422 errors come back as normal form errors.
        $payload = $request->only([
            'first_name',
            'last_name',
            'email',
            'phone_number',
            'password',
            'password_confirmation',
            'gdpr_accepted',
        ]);

        $json = $this->api->post('auth/register', $payload);

        // If register doesn't return a token, log in with the same credentials.
        if (! $this->api->hasToken($json)) {
            $json = $this->api->post('auth/login', [
                'email' => $payload['email'],
                'password' => $payload['password'] ?? '',
            ]);
        }

        $this->api->startSession($json);

        return redirect('/');
    }
}
