<?php

namespace Mucha\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Exceptions\ExtException;
use Mucha\Lib\Auth;
use Mucha\Lib\RestResponse as Re;
use Mucha\Models\ApiKey;
use Mucha\Models\User;

class ApiAuthorize
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle(Request $request, Closure $next)
  {
    try {
      $data = self::extractToken($request->header("Authorization"));
      $key  = self::getKey($data["uid"], $data["apikey"]);
      if ($key === null) {
        throw new Error("Token invalid");
      }

      $user = User::where("uid", $data["uid"])->first();
      Auth::login($user);
    } catch (Error $e) {
      throw ExtException::exposed("Unauthorized", 401);
    }

    return $next($request);
  }

  public static function getKey($uid, $key)
  {
    return ApiKey::where([
      "user_uid" => $uid,
      "key"      => $key,
    ])->first();
  }

  public static function extractToken($header)
  {
    if (!$header) {
      throw new Error("Extraction failed");
    }

    $match;
    preg_match("/^bearer (?P<token>.*)$/i", $header, $match);
    if (!array_key_exists("token", $match)) {
      throw new Error("Extraction failed");
    }

    $decoded    = base64_decode($match["token"]);
    $decodedArr = explode(":", $decoded);
    if (count($decodedArr) !== 2) {
      throw new Error("Extraction failed");
    }

    return [
      "uid"    => $decodedArr[0],
      "apikey" => $decodedArr[1],
    ];
  }
}
