<?php

use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ThrottleRequestsException $e, $request) {
            if ($request->is('login')) {
                Log::warning('Login rate limit exceeded', [
                    'email' => $request->input('email'),
                    'ip' => $request->ip(),
                ]);

                return redirect('/login')
                    ->withInput($request->only('email'))
                    ->with('login_error', 'Too many login attempts. Please wait 1 minute before trying again.');
            }
        });
    })->create();
