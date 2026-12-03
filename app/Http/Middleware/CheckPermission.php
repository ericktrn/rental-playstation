<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Allow pipe-separated alternatives e.g. permission:rentals.view|reports.view
        $permissions = explode('|', $permission);
        foreach ($permissions as $perm) {
            if ($user->hasPermission(trim($perm))) {
                return $next($request);
            }
        }

        abort(403, 'Akses ditolak: Role Anda (' . ($user->role?->name ?? 'Tanpa Role') . ') tidak memiliki hak akses [' . $permission . '].');
    }
}
