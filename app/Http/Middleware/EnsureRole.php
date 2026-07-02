<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $currentUser = $request->user();

        abort_unless($currentUser instanceof User, 403);

        $allowedRoles = array_map('strtolower', $roles);

        abort_unless(in_array(strtolower((string) $currentUser->role?->name), $allowedRoles, true), 403);

        return $next($request);
    }
}