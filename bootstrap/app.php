<?php
use App\Http\Middleware\{EnsureActiveUser, RoleMiddleware, SecurityHeaders};
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\{Exceptions, Middleware};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Header keamanan di semua request web
        $middleware->web(append: [SecurityHeaders::class]);

        $middleware->alias([
            'role'   => RoleMiddleware::class,
            'active' => EnsureActiveUser::class,
        ]);

        // Redirect tamu ke halaman login
        $middleware->redirectGuestsTo('/login');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Di production, error tidak membocorkan detail (APP_DEBUG=false)
    })->create();