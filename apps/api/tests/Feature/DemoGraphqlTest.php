<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DemoGraphqlTest extends TestCase
{
    #[Test]
    public function demo_page_query_returns_message_and_timestamp(): void
    {
        $response = $this->postJson('/graphql', [
            'query' => <<<'GQL'
                query DemoPage {
                  demoPage {
                    message
                    timestamp
                  }
                }
                GQL,
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.demoPage.message', 'Hello from Laravel GraphQL!');
        $this->assertNotEmpty($response->json('data.demoPage.timestamp'));
    }
}
