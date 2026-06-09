<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Any user with an assigned role may reach the CMS; per-section
        // access is enforced by the "permission" middleware.
        if (!auth()->user()->role_id) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
