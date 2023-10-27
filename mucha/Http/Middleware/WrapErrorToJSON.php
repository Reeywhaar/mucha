<?php

namespace Mucha\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Response;
use Mucha\Exceptions\ExtException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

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
    try {
      $response = $next($request);
      if (!empty($response->exception)) {
        throw $response->exception;
      }
      return $response;
    } catch (\Throwable $e) {
      $code = $this->getCode($e);

      if (Config::get("app.env") === "local" || Config::get("app.env") === "testing") {
        $data = [
          "error" => true,
          'message' => $e->getMessage(),
          'code' => $code,
        ];
        if (Config::get("app.env") === "local") {
          $data["trace"] = $e->getTraceAsString();
        }
        return Response::json($data, $code);
      }

      return Response::json([
        "error" => true,
        'message' => "Something bad happened",
        'code' => $code,
      ], $code);
    }
  }

  private function getCode(Throwable $e)
  {
    if ($e instanceof HttpException) {
      return $e->getStatusCode();
    }
    if ($e instanceof ExtException) {
      return $e->getCode();
    }
    return 500;
  }
}
