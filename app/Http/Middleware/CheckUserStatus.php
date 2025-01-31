<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->estatus !== 'ACTIVO') {
            Auth::logout();
            return redirect('/login')->withErrors(['email' => 'Tu cuenta está inactiva.']);
        }

        return $next($request);
    }
}
