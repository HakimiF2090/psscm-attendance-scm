<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return $next($request);
        }

        // If logged in but is a student, redirect to student dashboard
        if (auth()->check() && auth()->user()->isStudent()) {
            return redirect()->route('student.dashboard');
        }

        // Otherwise redirect to login
        return redirect()->route('login');
    }
}
