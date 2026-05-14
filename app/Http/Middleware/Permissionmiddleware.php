<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Usage in routes:
     *   ->middleware('permission:create_sale')
     *   ->middleware('permission:create_sale,view_reports')  // any of these
     */
    public function handle(Request $request, Closure $next, string ...$slugs): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin always passes
        if ($user->isAdmin()) {
            return $next($request);
        }

        foreach ($slugs as $slug) {
            if ($user->hasPermission(trim($slug))) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Forbidden. You lack permission.'], 403);
        }

        abort(403, 'You do not have permission to perform this action.');
    }
}
