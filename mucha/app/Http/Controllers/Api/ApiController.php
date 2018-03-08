<?php namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Lib\RestResponse as Re;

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
}
