<?php namespace Mucha\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mucha\Lib\RestResponse as Re;

class WrapErrorToJSON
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
    $response = $next($request);
    if ($request->wantsJson() && inRange($response->getStatusCode(), 400, 599)) {
      return new Re([
        'error'     => $response->getContent(),
        'errorCode' => $response->getStatusCode(),
      ], $response->getStatusCode());
    }

    return $response;
  }

}
