<?php

namespace Mucha\Exceptions;

use Exception;

class ExtException extends Exception
{
  public $exposed = false;

  public function __construct($message, $code = 500, Exception $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }

  public function setExposed($exposed)
  {
    $this->exposed = $exposed;
    return $this;
  }

  public static function exposed($message, $code = 500, Exception $previous = null)
  {
    $err = new ExtException($message, $code, $previous);
    $err->exposed = true;
    return $err;
  }
}
