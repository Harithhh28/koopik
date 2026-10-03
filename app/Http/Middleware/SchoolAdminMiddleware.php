<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restrict routes to school administrators/staff.
 * Koopik platform team also passes (they can access any school area).
 * School users can only access their own school's routes.
 */
class SchoolAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Koopik platform team can access any school area
        if ($user->isKoopikAdmin()) {
            return $next($request);
        }

        // School users must have a school and be school_admin or school_staff
        if (! $user->isSchoolAdmin() || ! $user->school_id) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }
            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}
