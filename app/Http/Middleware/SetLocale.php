<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if locale is stored in session
        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
        } else {
            // Default from settings or fallback to 'ar'
            $default = \App\Models\Setting::get('default_locale', 'ar');
            app()->setLocale($default);
        }

        return $next($request);
    }
}
