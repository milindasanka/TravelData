<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $module = null, $action = null): Response
    {
        if (!$module || !$action) {
            return $next($request);
        }

        $user = Auth::user();

        if (!$user || !$user->role) {
            abort(403, 'Unauthorized');
        }

        // Check if user's role has that permission
        $hasPermission = $user->role->permissions()
            ->where('module', $module)
            ->where('action', $action)
            ->exists();

        if (!$hasPermission) {
           abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
