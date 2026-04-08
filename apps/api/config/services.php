<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
    ],

    'anthropic' => [
        'api_key' => env('ANTHROPIC_API_KEY'),
    ],

    'firecrawl' => [
        'api_key' => env('FIRECRAWL_API_KEY'),
    ],

    'meta' => [
        'app_id' => env('META_APP_ID'),
        'app_secret' => env('META_APP_SECRET'),
        'redirect_uri' => env('META_REDIRECT_URI', env('APP_URL')),
        'frontend_url' => env('FRONTEND_URL', env('APP_URL')),
    ],

    'linkedin' => [
        'client_id' => env('LINKEDIN_CLIENT_ID'),
        'client_secret' => env('LINKEDIN_CLIENT_SECRET'),
        'redirect_uri' => env('LINKEDIN_REDIRECT_URI', env('APP_URL')),
        'frontend_url' => env('FRONTEND_URL', env('APP_URL')),
        'scopes' => ['openid', 'profile', 'email', 'w_member_social', 'r_basicprofile', 'r_organization_social'],
    ],

    /*
    |--------------------------------------------------------------------------
    | LinkedIn Community (Marketing API)
    |--------------------------------------------------------------------------
    |
    | Use when LINKEDIN_COMMUNITY_CLIENT_ID is set. Request only scopes your
    | app has in the LinkedIn Developer Portal.
    |
    */
    'linkedin_community' => [
        'client_id' => env('LINKEDIN_COMMUNITY_CLIENT_ID'),
        'client_secret' => env('LINKEDIN_COMMUNITY_CLIENT_SECRET'),
        'scopes' => ['r_basicprofile', 'r_member_social', 'w_member_social'],
    ],

    'rapidapi' => [
        'key' => env('RAPIDAPI_KEY'),
    ],

    'linkedin_rapidapi' => [
        'base_url' => env('LINKEDIN_RAPIDAPI_BASE_URL', 'https://professional-network-data.p.rapidapi.com/'),
        'host' => env('LINKEDIN_RAPIDAPI_HOST', 'professional-network-data.p.rapidapi.com'),
    ],

    'x_rapidapi' => [
        'base_url' => env('X_RAPIDAPI_BASE_URL', 'https://twitter-x.p.rapidapi.com/user/tweets'),
        'host' => env('X_RAPIDAPI_HOST', 'twitter-x.p.rapidapi.com'),
    ],

    'threads' => [
        'app_id' => env('THREADS_APP_ID', env('META_APP_ID')),
        'app_secret' => env('THREADS_APP_SECRET', env('META_APP_SECRET')),
        'redirect_uri' => env('THREADS_REDIRECT_URI'),
        'base_url' => env('THREADS_BASE_URL', 'https://graph.threads.net'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', rtrim((string) config('app.frontend_url'), '/').'/auth/google-callback'),
    ],

    'x' => [
        'client_id' => env('X_CLIENT_ID'),
        'client_secret' => env('X_CLIENT_SECRET'),
        'frontend_url' => env('FRONTEND_URL', config('app.frontend_url', 'http://localhost:5173')),
    ],

];
