<?php namespace App\Http\Middleware;

use App\Exceptions\ExtException as Error;
use App\Lib\RestResponse as Re;
use App\Models\ApiKey;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Auth\Guard;use Illuminate\Http\Request;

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
      $key = self::getKey($data["uid"], $data["apikey"]);
      if ($key === null) {
        throw new Error("Token invalid");
      }

      $user = User::where("uid", $data["uid"])->first();
      \Auth::login($user);
    } catch (Error $e) {
      return Re::Unauthorized("Unauthorized", 401);
    }

    return $next($request);
  }

  public static function getKey($uid, $key)
  {
    return ApiKey::where([
      "user_uid" => $uid,
      "key" => $key,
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

    $decoded = base64_decode($match["token"]);
    $decodedArr = explode(":", $decoded);
    if (count($decodedArr) !== 2) {
      throw new Error("Extraction failed");
    }

    return [
      "uid" => $decodedArr[0],
      "apikey" => $decodedArr[1],
    ];
  }
}
