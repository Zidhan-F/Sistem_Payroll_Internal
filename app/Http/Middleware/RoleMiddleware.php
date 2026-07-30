<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware {
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response {
        $username = $request->header('X-User-Action');

        if (empty($username)) {
            return response()->json([
                'status' => 401,
                'error' => 401,
                'messages' => ['error' => 'Autentikasi diperlukan. Header X-User-Action tidak ditemukan.']
            ], 401);
        }

        $user = DB::table('users')
                  ->select('role', 'is_active')
                  ->where('username', $username)
                  ->first();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'error' => 401,
                'messages' => ['error' => 'User tidak ditemukan.']
            ], 401);
        }

        if (isset($user->is_active) && !$user->is_active) {
            return response()->json([
                'status' => 403,
                'error' => 403,
                'messages' => ['error' => 'Akun Anda telah dinonaktifkan.']
            ], 403);
        }

        if (($user->role ?? '') === 'pending') {
            return response()->json([
                'status' => 403,
                'error' => 403,
                'messages' => ['error' => 'Akun Anda belum disetujui oleh Administrator.']
            ], 403);
        }

        $userRole = $user->role ?? 'staff';

        if ($userRole === 'admin') {
            return $next($request);
        }

        if (!empty($allowedRoles) && !in_array($userRole, $allowedRoles, true)) {
            return response()->json([
                'status' => 403,
                'error' => 403,
                'messages' => ['error' => "Akses ditolak. Role '$userRole' tidak memiliki izin untuk operasi ini."]
            ], 403);
        }

        return $next($request);
    }
}
