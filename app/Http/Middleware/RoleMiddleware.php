<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login')->with('error', 'অনুগ্রহ করে প্রথমে লগইন করুন।');
        }

        if (! $user->hasRole($roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden: insufficient role permissions.'], 403);
            }

            return redirect()->route('dashboard.redirect')
                ->with('error', 'এই পেজে প্রবেশের অনুমতি আপনার নেই।');
        }

        return $next($request);
    }
}
