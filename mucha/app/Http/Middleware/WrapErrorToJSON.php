<?php namespace App\Http\Middleware;

use App\Lib\RestResponse as Re;
use Closure;
use Illuminate\Http\Request;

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
        'error' => $response->getContent(),
        'errorCode' => $response->getStatusCode(),
      ], $response->getStatusCode());
    }

    return $response;
  }

}
