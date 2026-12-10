<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->session()->get('api_user');

        if (! $request->session()->has('api_token') || ! is_array($user)) {
            return redirect('/')->with('status', 'Kérjük, jelentkezz be.');
        }

        $generic = new GenericUser($user);
        Auth::setUser($generic);
        $request->setUserResolver(fn () => $generic);

        return $next($request);
    }
}
