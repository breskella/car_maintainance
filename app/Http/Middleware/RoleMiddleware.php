<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            // not authenticated
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], Response::HTTP_UNAUTHORIZED);
            }
            // redirect web users to login
            return redirect()->guest(route('login'));
        }

        if (!in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden'], Response::HTTP_FORBIDDEN);
            }
            // authenticated but wrong role; show forbidden page
            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
