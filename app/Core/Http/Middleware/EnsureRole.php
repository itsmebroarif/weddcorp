<?php

namespace App\Core\Http\Middleware;

use App\Core\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatas berbasis role: `->middleware('role:admin,finance')`.
 *
 * Matriks hak akses lengkap memakai Gate (lihat prd.md A2); middleware ini
 * untuk pembatasan kasar per route/ grup route.
 */
class EnsureRole
{
    /**
     * @param  Closure(Request): Response  $next
     * @param  string  ...$roles  nilai UserRole (mis. admin, coordinator, finance)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $allowed = array_values(array_filter(array_map(
            static fn (string $role): ?UserRole => UserRole::tryFrom($role),
            $roles,
        )));

        if ($user === null || $user->role === null || ! in_array($user->role, $allowed, true)) {
            abort(403, 'Anda tidak memiliki akses untuk halaman ini.');
        }

        return $next($request);
    }
}
