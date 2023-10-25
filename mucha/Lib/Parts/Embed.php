<?php

namespace Mucha\Lib\Parts;

use Mucha\Lib\Parts\Base;
use Mucha\Lib\Set;

class Embed extends Base
{
  public $type = 'embed';
  public $src;
  public $custom;

  public function __construct(string $src, ?array $custom = null)
  {
    $this->src = $src;
    if ($custom !== null) {
      $this->custom = new Set($custom);
    } else {
      $this->custom = new Set();
    }
  }

  public static function fromArray(array $arr): self
  {
    return new static($arr['src'], $arr['custom'] ?? []);
  }
}
