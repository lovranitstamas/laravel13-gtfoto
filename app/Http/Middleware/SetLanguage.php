<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
  public function handle(Request $request, Closure $next): Response
  {
    $lang = $request->query('lang', 'hu');

    App::setLocale(
      in_array($lang, ['hu', 'es'], true) ? $lang : 'hu'
    );

    return $next($request);
  }
}