<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\KonyvtarApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        // The API creates the token and sends the email.
        $this->api->post('auth/password/forgot', [
            'email' => Str::lower(trim($data['email'])),
        ]);

        // Same answer either way, so the form can't be used to find out who has an account
        return back()->with('status', 'Ha ez az e-mail cím regisztrálva van, elküldtük a jelszó-visszaállító linket.');
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed'],
        ]);

        // Password strength rules and token checks live in the API (422 -> form errors).
        $this->api->post('auth/password/reset', [
            'token' => $data['token'],
            'email' => $data['email'],
            'password' => $data['password'],
            'password_confirmation' => $request->input('password_confirmation'),
        ]);

        return redirect('/')->with('status', 'A jelszavad megváltozott, most már bejelentkezhetsz.');
    }
}
