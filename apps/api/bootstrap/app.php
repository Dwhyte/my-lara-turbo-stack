<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withBroadcasting(
        __DIR__.'/../routes/channel.php',
        ['middleware' => ['auth:sanctum']],
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response) {
            $request = request();
            if (! $request instanceof Request) {
                return $response;
            }

            $path = $request->path();
            $corsPaths = config('cors.paths', ['api/*', 'graphql', 'sanctum/csrf-cookie', 'broadcasting/*']);
            $matches = collect($corsPaths)->contains(fn (string $pattern) => Str::is($pattern, $path));
            if (! $matches) {
                return $response;
            }

            $origin = $request->header('Origin');
            $allowedOrigins = config('cors.allowed_origins', []);
            if ($origin && in_array($origin, $allowedOrigins, true)) {
                $response->headers->set('Access-Control-Allow-Origin', $origin);
            }
            if (config('cors.supports_credentials', false)) {
                $response->headers->set('Access-Control-Allow-Credentials', 'true');
            }

            return $response;
        });
    })->create();
