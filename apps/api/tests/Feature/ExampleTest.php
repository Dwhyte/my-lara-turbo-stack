<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    #[Test]
    public function health_endpoint_returns_success(): void
    {
        $response = $this->get('/up');

        $response->assertSuccessful();
    }
}
