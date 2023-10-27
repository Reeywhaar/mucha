<?php

namespace Mucha\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;
use Mucha\Exceptions\ExtException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{

  /**
   * A list of the exception types that should not be reported.
   *
   * @var array
   */
  protected $dontReport = [
    \Illuminate\Auth\AuthenticationException::class,
    \Illuminate\Auth\Access\AuthorizationException::class,
    \Symfony\Component\HttpKernel\Exception\HttpException::class,
    \Illuminate\Database\Eloquent\ModelNotFoundException::class,
    \Illuminate\Validation\ValidationException::class,
  ];

  /**
   * Report or log an exception.
   *
   * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
   *
   * @param  Throwable $e
   * @return void
   */
  public function report($e)
  {
    if ($e instanceof ExtException && $e->exposed) {
      return;
    }
    if ($e instanceof \Illuminate\Session\TokenMismatchException) {
      Log::warning('Cought Token Mismatch Exception', ['ip' => Request::ip()]);
      return;
    }
    return parent::report($e);
  }

  /**
   * Render an exception into an HTTP response.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  Throwable  $e
   */
  public function render($request, $e)
  {
    if ($request->wantsJson()) {
      $arr = ['error' => true, "message" => $this->getMessage($e), "code" => $this->getCode($e)];
      if (Config::get("app.env") === "local") {
        $arr['trace'] = $e->getTraceAsString();
      }
      return Response::json($arr, $arr["code"]);
    }

    if ($e instanceof \Illuminate\Session\TokenMismatchException) {
      $response = "CSRF violation";
      $code     = 401;
      return Response::make($response, $code);
    } else if ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
      $response = "Method not allowed";
      $code     = 405;
      return Response::make($response, $code);
    } else if ($e instanceof ExtException) {
      $response = $this->getMessage($e);
      $code     = $this->getCode($e);
      return Response::make($response, $code);
    }

    return parent::render($request, $e);
  }

  private function getMessage(Throwable $e)
  {
    if (Config::get('app.env') === 'local' || Config::get('app.env') === 'testing' || ($e instanceof ExtException && $e->exposed)) {
      return $e->getMessage();
    }
    return "Something bad happened";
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
