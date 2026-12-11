<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status !== 'active') {
            $user->clearRememberToken();

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $user->revokeSessions();

            return redirect()->route('login');
        }

        return $next($request);
    }
}
