<?php

namespace Mucha\Http\Controllers\Api;

use Illuminate\Support\Facades\Config;
use Mucha\Exceptions\ExtException;
use Mucha\Http\Controllers\Controller;
use Mucha\Lib\RestResponse as Re;

class ApiController extends Controller
{
  protected static function __normalizePath(string $path): string
  {
    $path = preg_replace('/\/{2,}/gi', '/', $path);
    return $path;
  }

  public static function notFound()
  {
    throw ExtException::exposed("Route not found", 404);
  }

  public static function config()
  {
    return Re::Success([
      "image_path" => Config::get('app.image_path'),
    ]);
  }
}
