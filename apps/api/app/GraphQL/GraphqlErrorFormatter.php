<?php

declare(strict_types=1);

namespace App\GraphQL;

use GraphQL\Error\Error;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Rebing\GraphQL\GraphQL as RebingGraphQL;

/**
 * Maps Laravel exceptions to GraphQL error extensions (e.g. extensions.code).
 */
final class GraphqlErrorFormatter
{
    public static function format(Error $e): array
    {
        $formatted = RebingGraphQL::formatError($e);
        $previous = $e->getPrevious();

        $code = self::resolveCode($previous);

        if ($code === null) {
            return $formatted;
        }

        $formatted['extensions'] ??= [];
        if (! isset($formatted['extensions']['code'])) {
            $formatted['extensions']['code'] = $code;
        }

        return $formatted;
    }

    private static function resolveCode(?\Throwable $previous): ?string
    {
        if ($previous === null) {
            return null;
        }

        if ($previous instanceof AuthorizationException) {
            return 'FORBIDDEN';
        }

        if ($previous instanceof AuthenticationException) {
            return 'UNAUTHENTICATED';
        }

        if ($previous instanceof ValidationException) {
            return 'BAD_USER_INPUT';
        }

        return null;
    }
}
