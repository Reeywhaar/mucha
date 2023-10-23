<?php

namespace Mucha\Lib;

class Bench
{
  private $start;
  private $msg;

  public function __construct($msg = "")

  {
    $this->start = microtime(true);
    $this->msg   = $msg;
  }

  public function end($val = null)
  {
    dump($this->msg . ": " . floor((microtime(true) - $this->start) * 1000000));
    return $val;
  }
}
