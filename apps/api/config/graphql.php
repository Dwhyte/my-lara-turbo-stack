<?php

declare(strict_types=1);

use App\GraphQL\Demo\Queries\DemoPage;
use App\GraphQL\Demo\Types\DemoPageType;
use App\GraphQL\GraphqlErrorFormatter;
use App\Http\Middleware\OptionalSanctumAuth;
use Illuminate\Http\Middleware\HandleCors;
use Rebing\GraphQL\GraphQL;
use Rebing\GraphQL\GraphQLController;
use Rebing\GraphQL\Support\CursorPaginationType;
use Rebing\GraphQL\Support\ExecutionMiddleware\AddAuthUserContextValueMiddleware;
use Rebing\GraphQL\Support\ExecutionMiddleware\AutomaticPersistedQueriesMiddleware;
use Rebing\GraphQL\Support\ExecutionMiddleware\ValidateOperationParamsMiddleware;
use Rebing\GraphQL\Support\PaginationType;
use Rebing\GraphQL\Support\SimplePaginationType;

return [
    'route' => [
        'prefix' => 'graphql',
        'controller' => GraphQLController::class.'@query',
        'middleware' => [
            HandleCors::class,
            OptionalSanctumAuth::class,
        ],
        'group_attributes' => [],
    ],

    'default_schema' => 'default',

    'batching' => [
        'enable' => true,
    ],

    'schemas' => [
        'default' => [
            'query' => [
                DemoPage::class,
            ],
            'mutation' => [],
            'types' => [
                DemoPageType::class,
            ],
            'middleware' => null,
            'method' => ['GET', 'POST'],
            'execution_middleware' => null,
        ],
    ],

    'types' => [
        DemoPageType::class,
    ],

    'error_formatter' => [GraphqlErrorFormatter::class, 'format'],

    'errors_handler' => [GraphQL::class, 'handleErrors'],

    'security' => [
        'query_max_complexity' => null,
        'query_max_depth' => null,
        'disable_introspection' => false,
    ],

    'pagination_type' => PaginationType::class,
    'simple_pagination_type' => SimplePaginationType::class,
    'cursor_pagination_type' => CursorPaginationType::class,

    'defaultFieldResolver' => null,
    'headers' => [],
    'json_encoding_options' => 0,

    'apq' => [
        'enable' => env('GRAPHQL_APQ_ENABLE', false),
        'cache_driver' => env('GRAPHQL_APQ_CACHE_DRIVER', config('cache.default')),
        'cache_prefix' => config('cache.prefix').':graphql.apq',
        'cache_ttl' => 300,
    ],

    'execution_middleware' => [
        ValidateOperationParamsMiddleware::class,
        AutomaticPersistedQueriesMiddleware::class,
        AddAuthUserContextValueMiddleware::class,
    ],

    'resolver_middleware_append' => null,
];
