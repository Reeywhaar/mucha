<?php namespace Mucha\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mucha\Traits\Authorized;

class Authenticate
{
  use Authorized;

  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle(Request $request, Closure $next)
  {
    if (self::isGuest()) {
      if ($request->ajax()) {
        return response('Unauthorized', 401);
      } else {
        return redirect()->guest('/users/login');
      }
    }

    return $next($request);
  }

}
