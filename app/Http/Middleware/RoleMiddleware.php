<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // Menggunakan variadic parameter (...$roles) agar aman menangkap berapapun parameter/string role yang dikirim
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !isset($user->role)) {
            abort(403, 'Unauthorized: Data user atau kolom role tidak ditemukan.');
        }

        $userRole = strtolower(trim($user->role));

        // Gabungkan semua argumen role jika dikirim terpisah atau dipisah koma
        $allowedRoles = [];
        foreach ($roles as $roleGroup) {
            foreach (explode(',', $roleGroup) as $r) {
                $cleaned = strtolower(trim($r));
                if (!empty($cleaned)) {
                    $allowedRoles[] = $cleaned;
                }
            }
        }

        if (!in_array($userRole, $allowedRoles)) {
            abort(403, "Anda tidak memiliki izin untuk mengakses halaman ini.");
        }

        return $next($request);
    }
}