<?php

namespace Mucha\Models;

use \Error;

class Page
{
  public $name;
  private static $__list;

  public function __construct(string $name)
  {
    foreach (self::getList() as $item) {
      if ("{$name}.blade.php" === $item) {
        $this->name = $name;
        return;
      }
    }

    throw new Error("Unknown page");
  }

  public function getView(): \Illuminate\View\View
  {
    return view("pages/{$this->name}");
  }

  public function getURL(): string
  {
    return url($this->name);
  }

  private static function getList(): array
  {
    if (!empty(self::$__list)) {
      return self::$__list;
    }
    $ls           = scandir(getcwd() . "/app/views/pages");
    self::$__list = array_filter($ls, function ($item) {
      return str_ends_with($item, ".blade.php");
    });
    return self::$__list;
  }

  public static function getPages(): array
  {
    return array_map(function ($x) {
      return new self(strstr($x, ".blade.php", true));
    }, self::getList());
  }
}
