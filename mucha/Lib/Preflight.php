<?php

namespace Mucha\Lib;

class Preflight
{
  static function get_root()
  {
    return getcwd();
  }

  static function ensure_storage()
  {
    $rootdir = self::get_root() . DIRECTORY_SEPARATOR . "storage";
    $subdirs = ["app", "logs", "bootstrap_cache", "framework" . DIRECTORY_SEPARATOR . "cache", "framework" . DIRECTORY_SEPARATOR . "sessions", "framework" . DIRECTORY_SEPARATOR . "views"];
    foreach ($subdirs as $dir) {
      $path = $rootdir . DIRECTORY_SEPARATOR . $dir;
      if (!is_dir($path)) {
        self::mkdir($path);
      }
    }
  }

  private static function mkdir(string $path)
  {
    try {
      if (!mkdir($path, 0774, true)) {
        $error = error_get_last();
        throw new \Exception($error['message']);
      }
    } catch (\Throwable $th) {
      throw new \Exception("Cannot create path {$path}", 0);
    }
  }
}
