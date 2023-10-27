<?php

namespace Mucha\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mucha\Lib\ExceptionJsonBuilder;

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
      return (new ExceptionJsonBuilder())->build($e);
    }
  }
}
