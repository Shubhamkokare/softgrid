<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Allow all Filament auth routes (login, logout, password reset)
        if ($request->routeIs('filament.admin.auth.*')) {
            return $next($request);
        }

        $user = auth()->user();

        // If not logged in → Filament will redirect to login
        if (!$user) {
            return $next($request);
        }

        // If logged in but not admin
        if ($user->role != 1) {
            auth()->logout();
            return redirect()->route('filament.admin.auth.login')
                ->withErrors(['email' => 'You are not allowed to access the admin panel.']);
        }

        return $next($request);
    }
}
