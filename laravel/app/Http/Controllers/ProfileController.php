<?php

namespace App\Http\Controllers;

use App\Services\KonyvtarApi;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function __construct(private KonyvtarApi $api)
    {
    }

    public function edit()
    {
        // Fresh copy from the API (also refreshes the cached session user).
        return view('profile.edit', ['user' => $this->api->refreshUser()]);
    }

    public function update(Request $request)
    {
        // The API validates; its 422 errors come back as normal form errors.
        $this->api->patch('profile', $request->except(['_token', '_method']));
        $this->api->refreshUser();

        return back()->with('status', 'Profil frissítve.');
    }

    public function updatePassword(Request $request)
    {
        try {
            $this->api->put('profile/password', $request->only([
                'current_password',
                'password',
                'password_confirmation',
            ]));
        } catch (ValidationException $e) {
            throw $e->errorBag('updatePassword');
        }

        return back()->with('status', 'Jelszó módosítva.');
    }

    public function destroy(Request $request)
    {
        // NOTE: the API has no DELETE profile route yet (see README) - add one
        // that checks `password` and deletes the authenticated user.
        try {
            $this->api->delete('profile', $request->only(['password']));
        } catch (ValidationException $e) {
            throw $e->errorBag('userDeletion');
        }

        $this->api->endSession();

        return redirect('/')->with('status', 'A fiókod törölve lett :(');
    }
}
