<?php

namespace Mucha\Lib;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Response;
use Mucha\Exceptions\ExtException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class ExceptionJsonBuilder
{
  public function build(Throwable $e)
  {

    $arr = ['error' => true, "message" => $this->getMessage($e), "code" => $this->getCode($e)];
    if (Config::get("app.env") === "local") {
      $arr['trace'] = $e->getTraceAsString();
    }

    return Response::json($arr, $arr["code"]);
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

  private function getMessage(Throwable $e)
  {
    if (Config::get('app.env') === 'local' || Config::get('app.env') === 'testing' || ($e instanceof ExtException && $e->exposed)) {
      return $e->getMessage();
    }
    return "Something bad happened";
  }
}
