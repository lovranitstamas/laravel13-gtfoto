<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Custom guest middleware.
 *
 * In Laravel 10, RedirectIfAuthenticated was included by default
 * in app/Http/Middleware.
 *
 * In Laravel 13, it is provided by the Laravel framework.
 * This custom implementation is retained to preserve
 * the JSON response for already authenticated users.
 */
class RedirectIfAuthenticated
{
  public function handle(Request $request, Closure $next, string ...$guards): Response
  {
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
      if (Auth::guard($guard)->check()) {

        if ($request->expectsJson()) {
          return response()->json([
            'message' => 'Already logged in!'
          ]);
        }

        return redirect('/home');
      }
    }

    return $next($request);
  }
}