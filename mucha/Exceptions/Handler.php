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

use function Laravel\Prompts\text;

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
   * @param  \Exception  $e
   * @return void
   */
  public function report(Throwable $e)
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
   * @param  \Exception  $e
   */
  public function render($request, Throwable $e)
  {
    if ($request->wantsJson()) {
      if (Config::get("app.env") === "local") {
        return Response::json(['error' => true, "message" => $e->getMessage(), "code" => $this->getCode($e), "trace" => $e->getTrace()]);
      } else {
        return Response::json(['error' => true, "message" => $this->getMessage($e), "code" => $this->getCode($e)], 500);
      }
    }


    if ($e instanceof \Illuminate\Session\TokenMismatchException) {
      $response = "CSRF violation";
      $code     = 401;
    } else if ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
      $response = "Method not allowed";
      $code     = 405;
    } else if ($e instanceof ExtException) {
      $response = Config::get('app.env') === 'local' || $e->exposed ? $e->getMessage() : 'Something went wrong';
      $code     = $this->getCode($e);
    } else {
      $r        = parent::render($request, $e);
      $response = $r->getContent();
      $code     = $this->getCode($e);
    }

    return Response::make($response, $code);
  }

  private function getMessage(Throwable $e)
  {
    if ($e instanceof ExtException && $e->exposed) {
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
    return $e->getCode() ?? 500;
  }
}
