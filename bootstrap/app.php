<?php

use App\Http\Middleware\AuthenticateSystemAdmin;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckPortalFeature;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnsureDevoteeAccountLinked;
use App\Http\Middleware\RedirectIfSystemAdminAuthenticated;
use App\Http\Middleware\SetLocale;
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
        $middleware->web(append: [
            SetLocale::class,
            CheckPortalFeature::class,
        ]);

        $middleware->alias([
            'role' => CheckRole::class,
            'permission' => CheckPermission::class,
            'devotee.linked' => EnsureDevoteeAccountLinked::class,
            'portal.feature' => CheckPortalFeature::class,
            'system_admin.auth' => AuthenticateSystemAdmin::class,
            'system_admin.guest' => RedirectIfSystemAdminAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
