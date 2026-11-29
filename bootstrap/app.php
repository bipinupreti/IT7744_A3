<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request) {
            // Give the user a fresh login form when the submitted form has expired.
            if (
                $response->getStatusCode() === 419
                && $request->routeIs('login.store')
                && ! $request->expectsJson()
            ) {
                return redirect()->route('login')->with(
                    'login_expired',
                    'Your login form expired. Please enter your username and password again.'
                );
            }

            return $response;
        });
    })->create();