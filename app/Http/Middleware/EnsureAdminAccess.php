<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    /**
     * Ensure the authenticated user is active and holds at least one role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('admin.login');
        }

        if (! $user->canAccessAdmin()) {
            abort(403, 'Akun Anda tidak memiliki akses ke panel admin.');
        }

        return $next($request);
    }
}
