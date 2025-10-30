<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureActivated
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return $next($request);
        }

        // Allow the pending page itself through even if inactive
        if ($request->routeIs('edc.pending') || $request->is('edcpanel/pending-activation')) {
            return $next($request);
        }

        if (!auth()->user()->is_active) {
            // Prefer the named route if it exists; otherwise fall back to the URL
            if (app('router')->has('edc.pending')) {
                return redirect()
                    ->route('edc.pending')
                    ->with('status', 'Logged in successfully, but your account is not activated yet. Please contact the authority.');
            }

            return redirect('/edcpanel/pending-activation')
                ->with('status', 'Logged in successfully, but your account is not activated yet. Please contact the authority.');
        }

        return $next($request);
    }
}
