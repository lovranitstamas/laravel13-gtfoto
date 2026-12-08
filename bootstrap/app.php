<?php

use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\SetLanguage;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    api: __DIR__ . '/../routes/api.php',
    commands: __DIR__ . '/../routes/console.php',
    health: '/up',
  )
  ->withMiddleware(function (Middleware $middleware): void {
    //Added
    //feat: enable Sanctum stateful API authentication
    $middleware->statefulApi();

    //chore: exclude login route from CSRF protection
    $middleware->validateCsrfTokens(except: [
      'login',
    ]);

    //feat: register custom guest middleware for authenticated users
    $middleware->alias([
      'guest' => RedirectIfAuthenticated::class,
      'csrf.disable' => EnsureFrontendRequestsAreStateful::class,
    ]);

    // Set the application locale based on the request's language parameter.
    $middleware->api(prepend: [
      SetLanguage::class,
    ]);

  })
  ->withExceptions(function (Exceptions $exceptions): void {
    //
  })->create();
