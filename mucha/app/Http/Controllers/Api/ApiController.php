<?php namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Lib\RestResponse as Re;
use Config;

class ApiController extends Controller
{
  protected static function __normalizePath(string $path): string
  {
    $path = preg_replace('/\/{2,}/gi', '/', $path);
    return path;
  }

  public static function notFound()
  {
    return Re::NotFound("Route not found");
  }

  public static function config()
  {
    return Re::Success([
      "image_path" => Config::get('app.image_path'),
    ]);
  }
}
