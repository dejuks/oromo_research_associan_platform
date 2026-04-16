<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role, $module): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        // ✅ Check if user is logged in
        if (!$user) {
            return redirect()->route('login');
        }

        // ✅ Super admin bypass
        if ($user->is_super_admin) {
            return $next($request);
        }

        if (!$user->hasRole($role, $module)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}