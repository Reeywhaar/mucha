<?php

namespace Mucha\Tests\ValidationRules;

use Respect\Validation\Rules\AbstractRule;

class Sorted extends AbstractRule
{
  private $fn;
  private $asc;

  public function __construct(callable $fn = null, bool $asc = true)
  {
    $this->fn = $fn ?? function ($x) {
      return $x;
    };
    $this->asc = $asc;
  }

  public function validate($arr)
  {
    $count = count($arr);
    if ($count < 2) {
      return true;
    }

    for ($i = 1; $i < $count; $i++) {
      if (
        ($this->asc && ($this->fn)($arr[$i]) < ($this->fn)($arr[$i - 1]))
        || (!$this->asc && ($this->fn)($arr[$i]) > ($this->fn)($arr[$i - 1]))
      ) {
        return false;
      }
    }
    return true;
  }
}
