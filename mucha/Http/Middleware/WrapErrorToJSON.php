<?php

namespace Mucha\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Response;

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
    if (!empty($response->exception)) {
      if (Config::get("app.env") !== "local") {
        return Response::json([
          'error' => "Something bad happened",
          'status' => $response->getStatusCode() ?? 500,
        ], $response->getStatusCode() ?? 500);
      } else {
        return Response::json([
          'error' => $response->exception->getMessage(),
          "trace" => $response->exception->getTrace(),
          'status' => $response->getStatusCode() ?? 500,
        ], $response->getStatusCode() ?? 500);
      }
    }

    return $response;
  }
}
