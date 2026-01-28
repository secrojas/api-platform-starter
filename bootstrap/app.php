<?php

use App\Domain\Shared\Exceptions\DomainException;
use App\Presentation\Http\Middleware\ApiResponseMiddleware;
use App\Presentation\Http\Middleware\AuditLogMiddleware;
use App\Presentation\Http\Middleware\CorrelationIdMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            CorrelationIdMiddleware::class,
            ApiResponseMiddleware::class,
        ]);

        $middleware->api(append: [
            AuditLogMiddleware::class,
        ]);

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (DomainException $e, Request $request) {
            if ($request->expectsJson()) {
                $statusCode = match (true) {
                    str_contains($e->getMessage(), 'not found') => 404,
                    str_contains($e->getMessage(), 'Unauthorized') => 401,
                    str_contains($e->getMessage(), 'already exists') => 409,
                    default => 422,
                };

                return response()->json([
                    'success' => false,
                    'error' => [
                        'code' => 'DOMAIN_ERROR',
                        'message' => $e->getMessage(),
                    ],
                    'correlation_id' => $request->header('X-Correlation-ID'),
                ], $statusCode);
            }
        });
    })->create();
