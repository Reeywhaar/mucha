<?php

namespace Mucha\Http\Controllers\Front;

use Error;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Mucha\Exceptions\ExtException;
use Mucha\Http\Controllers\Controller;
use Mucha\Lib\Auth;
use Mucha\Models\Thumb;

class ThumbsController extends Controller
{
  public static function getSignHash($url, $maxWidth = null, $maxHeight = null)
  {
    return base64_encode(hash("sha256", implode(":", [Config::get("app.key"), $url, $maxWidth, $maxHeight])));
  }
  private static function checkSignHash($url, $maxWidth = null, $maxHeight = null, $hash)
  {
    return hash("sha256", implode(":", [Config::get("app.key"), $url, $maxWidth, $maxHeight])) === base64_decode($hash);
  }

  public static function index($url)
  {
    $maxHeight = Request::query()["height"] ?? null;
    $maxWidth  = Request::query()["width"] ?? null;
    $hash      = Request::query()["hash"] ?? null;
    $maxHeight = intval($maxHeight) !== 0 ? intval($maxHeight) : null;
    $maxWidth  = intval($maxWidth) !== 0 ? intval($maxWidth) : null;
    $url       = "/" . $url;

    $hashMatch = self::checkSignHash($url, $maxWidth, $maxHeight, $hash);

    try {
      passes($hashMatch || Auth::check(), ExtException::exposed("Not authorized", 403));
      passes(!empty($url), new Error("url empty"));
      passes(!preg_match("/\.\.\//", $url), new Error("Wrong url"));
      passes(!!$maxHeight || !!$maxWidth, new Error("height or width query required"));
      $thumb = Thumb::get($url, $maxWidth, $maxHeight);
    } catch (\Throwable $e) {
      Log::error($e->getMessage());
      App::abort(404);
    }

    return redirect($thumb['url']);
  }
}
