<?php

namespace Mucha\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class ForceSSL
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle(Request $request, Closure $next)
  {
    if (Config::get("app.forcessl") && !$request->secure()) {
      $url = $request->fullUrl();
      $url = \preg_replace("/^http:/", "https:", $url, 1);
      return redirect($url);
    }

    return $next($request);
  }
}
