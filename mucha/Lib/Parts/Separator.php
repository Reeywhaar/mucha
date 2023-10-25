<?php

namespace Mucha\Lib\Parts;

use Mucha\Lib\Parts\Base;
use Mucha\Lib\Set;

class Separator extends Base
{
  public $type = 'separator';
  public $height;
  public $custom;

  public function __construct(int $height, ?array $custom = null)
  {
    $this->height = $height;
    if ($custom !== null) {
      $this->custom = new Set($custom);
    } else {
      $this->custom = new Set();
    }
  }

  public static function fromArray(array $arr): self
  {
    return new static($arr['height'], $arr['custom'] ?? []);
  }
}
