<?php namespace Mucha\Exceptions;

use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Request as RequestStatic;
use Mucha\Exceptions\ExtException;
use Symfony\Component\HttpKernel\Exception\HttpException;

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
  public function report(\Throwable $e)
  {
    if ($e instanceof \Illuminate\Session\TokenMismatchException) {
      \Log::warning('cought Token Mismatch Exception', ['ip' => RequestStatic::ip()]);
      return;
    }
    return parent::report($e);
  }

  /**
   * Render an exception into an HTTP response.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Exception  $e
   * @return \Illuminate\Http\Response
   */
  public function render($request, \Throwable $e): Response
  {
    if (!empty($request->route()) && $request->route()->getPrefix() === 'api') {
      return $this->renderApi($e);
    }
    if ($e instanceof \Illuminate\Session\TokenMismatchException) {
      $response = "CSRF violation";
      $code     = 401;
    } else if ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
      $response = "Method not allowed";
      $code     = 405;
    } else if ($e instanceof ExtException) {
      $response = \Config::get('app.env') === 'local' ? $e->getFull() : 'Something went wrong';
      $code     = 401;
    } else {
      $r        = parent::render($request, $e);
      $response = $r->getContent();
      $code     = $r->status();
    }

    if ($request->wantsJson()) {
      $response = ['error' => $response];
    }
    return new Response($response, $code);
  }

  public function renderApi($error)
  {
    if (\Config::get("app.env") !== "local") {
      return new Response("Something went wrong", 500);
    };
    $msg = $error instanceof ExtException ? $error->getFull() : $error->getMessage();
    \ob_start();
    print("<b>Error occured</b>: " . $msg);
    dump($error->getTrace());
    $output = ob_get_contents();
    ob_end_clean();
    return new Response($output, 500);
  }
}
