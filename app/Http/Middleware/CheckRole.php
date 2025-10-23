<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response; // ✅ Tambahkan ini

class CheckRole
{
    public function handle(Request $request, Closure $next, $role): Response // ✅ Pastikan return type Response
    {
        $user = auth()->user();

        // Log untuk debug
        Log::info('CheckRole Middleware', [
            'user' => $user,
            'expected_role' => $role,
        ]);

        // Jika belum login
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Jika role tidak sesuai
        if ($user->role !== $role) {
            return response()->json(['message' => 'Forbidden - Only ' . $role . ' can access'], 403);
        }

        return $next($request);
    }
}
