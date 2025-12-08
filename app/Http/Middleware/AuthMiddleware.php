<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**A
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if($user->role === 1)   
        {
            abort(403, 'Unauthorized action. Login as a user to access this page.');
        }

        if (!$user || ! $user->hasVerifiedEmail() || $user->role != 0) 
        {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Email not verified or unauthorized role'], 403);
            }
            return redirect('/email/verify');
        }
        return $next($request);
    }


//     public function handle(Request $request, Closure $next): Response
// {
//     $user = $request->user();

//     if (!$user || !$user->hasVerifiedEmail()) {
//         if ($request->expectsJson()) {
//             return response()->json(['error' => 'Email not verified'], 403);
//         }
//         return redirect('/email/verify');
//     }

//     return $next($request);
// }

// }
}
