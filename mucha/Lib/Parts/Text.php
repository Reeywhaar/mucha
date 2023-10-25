<?php

namespace Mucha\Lib\Parts;

use Mucha\Lib\Parts\Base;
use Mucha\Lib\Set;

class Text extends Base implements \JsonSerializable
{
  public $type = 'text';
  public $text;
  public  $custom;

  public function __construct(string $text, ?array $custom = null)
  {
    $this->text = $text;
    if ($custom !== null) {
      $this->custom = new Set($custom);
    } else {
      $this->custom = new Set();
    }
  }

  public function __toString(): string
  {
    return $this->formatted();
  }

  public function JsonSerialize(): array
  {
    return [
      "type"      => $this->type,
      "text"      => $this->raw(),
      "formatted" => $this->formatted(),
      "custom"    => $this->custom,
    ];
  }

  public function formatted(): string
  {
    $out = str_replace('{{domain}}', url("/"), $this->text);
    $out = preg_replace('/\<[^\<]*\>\<br\>\<[^\<]*\>/mi', "<br>", $out);
    $out = preg_replace('/\<\/([^\>]*)\>\s*\<\1\>/mi', "<br>", $out);
    return $out;
  }

  public function raw(): string
  {
    return $this->text;
  }

  public static function fromArray(array $arr): self
  {
    return new static($arr['text'], $arr['custom'] ?? []);
  }
}
