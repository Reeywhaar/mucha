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
      $code = $response->exception->getCode() ?? 500;
      if (Config::get("app.env") !== "local") {
        return Response::json([
          "error" => true,
          'message' => "Something bad happened",
          'status' => $code,
        ], $code);
      } else {
        return Response::json([
          "error" => true,
          'message' => $response->exception->getMessage(),
          'status' => $code,
          "trace" => $response->exception->getTrace(),
        ], $code);
      }
    }

    return $response;
  }
}
