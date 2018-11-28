<?php namespace Mucha\Exceptions;

class ExtException extends \Exception
{
  private $context = [];
  public function __construct($message, $context = '', $code = 0, Exception $previous = null)
  {
    parent::__construct($message, $code, $previous);
    $this->context = $context;
  }

  public function getContext()
  {
    return $this->context;
  }

  public function getFull()
  {
    $out = $this->getMessage();
    if (!empty($this->getContext())) {
      $out .= " " . $this->getContext();
    }
    return $out;
  }
}
