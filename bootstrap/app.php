<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException; // <-- Import this class

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    // ->withMiddleware(function (Middleware $middleware) {
    //     $middleware->use([
    //         \Illuminate\Http\Middleware\HandleCors::class,
    //     ]);
    // })
    ->withExceptions(function (Exceptions $exceptions) {
        // CATCH VALIDATION EXCEPTION AND ADD CORS HEADERS
        $exceptions->render(function (ValidationException $e, $request) {
            // Get the default 422 JSON response
            $response = $e->getResponse() ?: response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $e->errors(),
            ], 422);

            // Add the necessary CORS headers manually
            $response->headers->set('Access-Control-Allow-Origin', '*'); // Use your actual frontend origin instead of '*' if possible
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With, Authorization');

            return $response;
        });

    })->create();