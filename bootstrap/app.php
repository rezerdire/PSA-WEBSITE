<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(headers: Request::HEADER_X_FORWARDED_PROTO);
        $middleware->redirectGuestsTo(fn (Request $request): string => $request->is('member*') ? route('member.login') : '/admin/login');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {
            if (! $request->routeIs('member.activate.store')) {
                return null;
            }

            $retryAfter = max(60, (int) ($exception->getHeaders()['Retry-After'] ?? 60));
            $minutes = (int) ceil($retryAfter / 60);

            return back()
                ->withErrors(['email' => "Too many activation attempts. Please wait {$minutes} minute(s) and try again."])
                ->withInput($request->except(['password', 'password_confirmation']));
        });
    })->create();
