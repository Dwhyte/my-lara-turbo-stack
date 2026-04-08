<?php

declare(strict_types=1);

namespace App\GraphQL\Demo\Types;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class DemoPageType extends GraphQLType
{
    protected $attributes = [
        'name' => 'DemoPage',
        'description' => 'Sample payload for the starter Demo B page (GraphQL instead of Inertia props).',
    ];

    public function fields(): array
    {
        return [
            'message' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'Greeting or status message from the API.',
            ],
            'timestamp' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'ISO 8601 timestamp when the payload was generated.',
            ],
        ];
    }
}
