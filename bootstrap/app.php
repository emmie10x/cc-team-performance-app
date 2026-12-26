<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Discover the application's app/Console/Commands classes, including
    // the assistance screenshot retention command added by this feature.
    ->withCommands()
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Require every authenticated web account to complete one-time email verification.
        // The verification screen, OTP endpoints and logout remain accessible.
        $middleware->appendToGroup('web', \App\Http\Middleware\RequireVerifiedEmail::class);

        // Enforce the account session-version marker for all authenticated web requests.
        // Email changes rotate the version so every other active session is revoked,
        // including deployments that use file-backed sessions.
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureCurrentSessionVersion::class);

        // Run the granular permission check after the session security check.
        // Unmapped routes retain their existing role/controller protection.
        $middleware->appendToGroup('web', \App\Http\Middleware\AccessPermissionMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
