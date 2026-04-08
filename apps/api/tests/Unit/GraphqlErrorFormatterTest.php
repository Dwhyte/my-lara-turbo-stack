<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\GraphQL\GraphqlErrorFormatter;
use GraphQL\Error\Error;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GraphqlErrorFormatterTest extends TestCase
{
    #[Test]
    public function maps_authorization_exception_to_forbidden(): void
    {
        $previous = new AuthorizationException;
        $e = new Error($previous->getMessage(), null, null, null, null, $previous);
        $formatted = GraphqlErrorFormatter::format($e);

        $this->assertSame('FORBIDDEN', $formatted['extensions']['code'] ?? null);
    }

    #[Test]
    public function maps_authentication_exception_to_unauthenticated(): void
    {
        $previous = new AuthenticationException;
        $e = new Error($previous->getMessage(), null, null, null, null, $previous);
        $formatted = GraphqlErrorFormatter::format($e);

        $this->assertSame('UNAUTHENTICATED', $formatted['extensions']['code'] ?? null);
    }

    #[Test]
    public function maps_validation_exception_to_bad_user_input(): void
    {
        $previous = ValidationException::withMessages(['email' => ['invalid']]);
        $e = new Error('validation', null, null, null, null, $previous);
        $formatted = GraphqlErrorFormatter::format($e);

        $this->assertSame('BAD_USER_INPUT', $formatted['extensions']['code'] ?? null);
    }

    #[Test]
    public function does_not_override_existing_code_extension(): void
    {
        $previous = new AuthorizationException;
        $e = new Error($previous->getMessage(), null, null, null, null, $previous, ['code' => 'CUSTOM']);
        $formatted = GraphqlErrorFormatter::format($e);

        $this->assertSame('CUSTOM', $formatted['extensions']['code'] ?? null);
    }
}
