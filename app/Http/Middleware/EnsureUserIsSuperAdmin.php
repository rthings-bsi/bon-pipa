<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    /**
     * Handle an incoming request.
     * Middleware to ensure only users with 'super_admin' role can access admin panel
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is not authenticated
        if (!Auth::check()) {
            return redirect()
                ->route('filament.admin.auth.login')
                ->with('error', 'Please login to access the admin panel.');
        }

        // If user doesn't have super_admin role
        if (!Auth::user()->hasRole('super_admin')) {
            // Return 403 Forbidden response with custom view
            return response()
                ->view('errors.403', [
                    'message' => 'Access denied: Administrator privileges required'
                ], 403);
        }

        return $next($request);
    }
}