<?php

namespace Mucha\Lib\Parts;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Mucha\Lib\Parts\Base;
use Mucha\Lib\Path;
use Mucha\Lib\Set;
use Mucha\Models\File;
use Mucha\Models\Thumb;
use Throwable;

class Img extends Base
{
  public $type = 'img';
  public $src;
  public $title;
  public $alt;
  public $width;
  public $height;
  public $custom;

  public function __construct(
    string $src,
    ?string $title = "",
    ?string $alt = "",
    ?int $width = null,
    ?int $height = null,
    ?array $custom = null
  ) {
    $this->src    = $src;
    $this->title  = $title ?? "";
    $this->alt    = $alt ?? "";
    $this->width  = $width ?? null;
    $this->height = $height ?? null;
    if ($this->width === null || $this->height === null) {
      $this->__fillSize();
    }
    if ($custom !== null) {
      $this->custom = new Set($custom);
    } else {
      $this->custom = new Set();
    }
  }

  public function getThumb($width, $height)
  {
    $url = $this->getURL();

    if (!str_starts_with($url, url(Config::get("app.static_path_url")))) {
      return $url;
    }
    try {
      return Thumb::get($this->src, $width, $height)['url'];
    } catch (\Throwable $e) {
      return $url;
    }
  }

  private function __fillSize()
  {
    $src = $this->src;
    if (substr($src, 0, 1) === '/') {
      $src = Path::resolve(Config::get("app.static_path"), ".$src");
    };
    try {
      list($width, $height, $type) = @getimagesize($src);
      $this->width                 = $width;
      $this->height                = $height;
    } catch (Throwable $e) {
      Log::error($e->getMessage());
    }
  }

  public function getURL(): string
  {
    if (substr($this->src, 0, 1) === "/") {
      return url(Config::get("app.static_path_url")) . $this->src;
    }
    return $this->src;
  }

  public static function fromArray(array $arr): self
  {
    return new static(
      $arr['src'],
      $arr['title'] ?? null,
      $arr['alt'] ?? null,
      $arr['width'] ?? null,
      $arr['height'] ?? null,
      $arr['custom'] ?? []
    );
  }
}
