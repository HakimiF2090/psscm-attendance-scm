<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is authenticated and is flagged to change password
        if (auth()->check() && auth()->user()->must_change_password) {
            // Bypass redirect loop on change-profile and logout routes
            if (!$request->is('change-profile') && !$request->is('logout')) {
                return redirect()->route('profile.change')
                    ->with('notice', 'You are using a temporary password. Please change your password before continuing.');
            }
        }

        return $next($request);
    }
}
