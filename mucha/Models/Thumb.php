<?php

namespace Mucha\Models;

use claviska\SimpleImage;
use Error;
use Illuminate\Support\Facades\Config;
use Mucha\Exceptions\ExtException;
use Mucha\Http\Controllers\Api\FileController;
use Mucha\Models\File;

class Thumb
{
  private static $root;

  public static function init()
  {
    self::$root = File::resolve(dirname(base_path()), Config::get("app.thumbs_directory"));
    if (!is_dir(self::$root)) {
      mkdir(self::$root);
    };
  }

  private static function abs($url)
  {
    return self::$root . "/" . $url;
  }

  private static function isImage($path)
  {
    $mime = mime_content_type($path);
    return in_array($mime, ["image/jpeg", "image/png", "image/gif"], true);
  }

  private static function getSize($path)
  {
    $data = getimagesize($path);
    return [
      "width"  => $data[0],
      "height" => $data[1],
      "mime"   => $data["mime"],
    ];
  }

  private static function calculateSize($size, $maxWidth = null, $maxHeight = null): array
  {
    if (!$maxWidth) {
      $mHeight = min($size["height"], $maxHeight);
      $ratio   = $size["height"] / $mHeight;
      return [
        "width"  => intval(round($size["width"] / $ratio)),
        "height" => $mHeight,
      ];
    }
    if (!$maxHeight) {
      $mWidth = min($size["width"], $maxWidth);
      $ratio  = $size["width"] / $mWidth;
      return [
        "width"  => $mWidth,
        "height" => intval(round($size["height"] / $ratio)),
      ];
    }
    if ($size["width"] <= $maxWidth && $size["height"] <= $maxHeight) {
      return $size;
    };
    $ratioX = $maxWidth / $size["width"];
    $ratioY = $maxHeight / $size["height"];
    $ratio  = min($ratioX, $ratioY);
    return [
      "width"  => intval(round($size["width"] * $ratio)),
      "height" => intval(round($size["height"] * $ratio)),
    ];
  }

  private static function getHash($url, int $maxWidth = null, int $maxHeight = null): string
  {
    passes($maxWidth || $maxHeight, ExtException::exposed("maxHeight or maxWidth required", 400));
    $original = FileController::abs("/" . $url);
    $mtime    = filemtime($original);
    $size     = self::getSize($original);
    $newSize  = self::calculateSize($size, $maxWidth, $maxHeight);
    $name     = Config::get("app.key") . ":" . $url . ":" . $mtime . ":" . $newSize["width"] . "x" . $newSize["height"];
    $hash     = hash("sha256", $name);
    return $hash;
  }

  private static function scaleImage($image, int $maxWidth = null, int $maxHeight = null)
  {
    $file = new SimpleImage();
    $file
      ->fromFile($image)
      ->resize($maxWidth, $maxHeight);
    return $file;
  }

  public static function get($url, int $maxWidth = null, int $maxHeight = null)
  {
    $original = FileController::abs("/" . $url);
    passes(is_file($original), ExtException::exposed("File not exists", 400));
    passes(self::isImage($original), ExtException::exposed("File is not image", 400));
    $hash          = self::getHash($url, $maxWidth, $maxHeight);
    $thumbLocation = self::abs($hash);
    if (is_file($thumbLocation)) {
      $mime = mime_content_type($thumbLocation);
      return [
        "url"  => url(Config::get("app.thumbs_directory_url") . "/" . $hash),
        "hash" => $hash,
        "path" => $thumbLocation,
        "mime" => $mime,
      ];
    };

    $size    = self::getSize($original);
    $newSize = self::calculateSize($size, $maxWidth, $maxHeight);
    if ($newSize["width"] >= $size["width"] && $newSize["height"] >= $size["height"]) {
      $mime = mime_content_type($original);
      return [
        "hash" => hash("sha256", $url),
        "path" => $original,
        "url"  => url(Config::get("app.static_path_url")) . $url,
        "mime" => $mime,
      ];
    }

    $image = self::scaleImage($original, $newSize["width"], $newSize["height"]);
    $image->toFile($thumbLocation);
    return [
      "hash" => $hash,
      "path" => $thumbLocation,
      "url"  => url(Config::get("app.thumbs_directory_url") . "/" . $hash),
      "mime" => $image->getMimeType(),
    ];
  }
}

Thumb::init();
