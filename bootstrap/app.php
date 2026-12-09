<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $proxies = env('TRUSTED_PROXIES');
        $middleware->trustProxies(at: $proxies ? array_map('trim', explode(',', $proxies)) : null);
        $middleware->append(SecurityHeaders::class);
        $middleware->encryptCookies(except: ['ga_lang', 'ga_theme']);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
