<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware that optionally authenticates users from Bearer tokens.
 * Unlike auth:sanctum, this doesn't fail for unauthenticated requests.
 * Perfect for GraphQL where some queries need auth and some don't.
 */
class OptionalSanctumAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if ($token) {
            $accessToken = PersonalAccessToken::findToken($token);

            if ($accessToken && ! $this->isExpired($accessToken)) {
                $user = $accessToken->tokenable;

                // Only set user if it implements Authenticatable
                if ($user instanceof Authenticatable) {
                    auth()->setUser($user);

                    // Update last used timestamp
                    $accessToken->forceFill(['last_used_at' => now()])->save();
                }
            }
        }

        return $next($request);
    }

    /**
     * Check if the token is expired
     */
    protected function isExpired(PersonalAccessToken $accessToken): bool
    {
        if (! $accessToken->expires_at) {
            return false;
        }

        return $accessToken->expires_at->isPast();
    }
}
