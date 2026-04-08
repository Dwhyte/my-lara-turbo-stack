<?php

declare(strict_types=1);

namespace App\GraphQL\Demo\Queries;

use GraphQL\Type\Definition\Type;
use Illuminate\Support\Carbon;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;

class DemoPage extends Query
{
    protected $attributes = [
        'name' => 'demoPage',
        'description' => 'Starter demo: data for Demo Page B (replaces Inertia server props).',
    ];

    public function type(): Type
    {
        return GraphQL::type('DemoPage');
    }

    public function args(): array
    {
        return [];
    }

    public function resolve($root, array $args): array
    {
        return [
            'message' => 'Hello from Laravel GraphQL!',
            'timestamp' => Carbon::now()->toIso8601String(),
        ];
    }
}
