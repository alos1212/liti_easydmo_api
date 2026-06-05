<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (! $user) {
            return new JsonResponse([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        // The admin role manages the authorization catalog and does not need
        // explicit permission rows assigned up front.
        if ($user->hasAnyRole(['admin'])) {
            return $next($request);
        }

        if ($permissions === [] || ! $user->hasAnyPermission($permissions)) {
            return new JsonResponse([
                'message' => 'Forbidden. Insufficient permissions.',
            ], 403);
        }

        $token = $user->currentAccessToken();

        if ($token && ! $token->can('*')) {
            $tokenHasPermission = collect($permissions)
                ->contains(fn (string $permission): bool => $token->can($permission));

            if (! $tokenHasPermission) {
                return new JsonResponse([
                    'message' => 'Forbidden. Token lacks required permission.',
                ], 403);
            }
        }

        return $next($request);
    }
}
