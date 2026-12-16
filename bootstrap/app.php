<?php

use App\Http\Middleware\AutoLoginDemoUser;
use App\Http\Middleware\SetLocale;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [AutoLoginDemoUser::class, SetLocale::class]);

        $middleware->prependToPriorityList(before: AuthenticatesRequests::class, prepend: AutoLoginDemoUser::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
