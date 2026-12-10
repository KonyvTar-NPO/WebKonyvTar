<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Makes the user stored in the session (from the API) look like a logged-in
 * Laravel user, so the stock `auth` / `guest` middleware, @auth, auth()->user()
 * and $request->user() keep working without a local users table.
 */
class ApiSessionUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->hasSession() ? $request->session()->get('api_user') : null;

        if (is_array($user) && $request->session()->has('api_token')) {
            $generic = new GenericUser($user);

            Auth::setUser($generic);
            $request->setUserResolver(fn () => $generic);
        }

        return $next($request);
    }
}
