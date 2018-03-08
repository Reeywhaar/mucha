<?php namespace App\Http\Controllers\Api;

use App\Events\UserLoginFail;
use App\Events\UserLoginSuccess;
use App\Exceptions\ExtException as Error;
use App\Http\Controllers\Api\ApiController;
use App\Lib\RestResponse as Re;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Request;

class UsersController extends ApiController
{
  private static function __sortByCount(array $arr): array
  {
    $counts = array_count_values($arr);
    arsort($counts);
    return array_keys($counts);
  }

  private static function __generateUserHash($user)
  {
    $key = config('app.key');
    return hash('sha256', $user->name . $key . $user->email);
  }

  /**
   * @ApiDescription(section="User", description="Get info on logged in user")
   * @ApiMethod(type="get")
   * @ApiRoute(name="/api/users")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function get()
  {
    $resp = self::_get();
    $resp->api_keys;
    $resp->makeVisible(["id", "uid", "name", "email", "api_keys"]);
    return Re::Success($resp);
  }

  public static function _get()
  {
    return Auth::user();
  }

  /**
   * @ApiDescription(section="User", description="Log in user with givern credentials")
   * @ApiMethod(type="post")
   * @ApiRoute(name="/api/users/login")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="email", type="string", nullable=false, description="User e-mail")
   * @ApiParams(name="password", type="string", nullable=false, description="User password")
   * @ApiParams(name="remember", type="boolean", nullable=true, description="Remember me option")
   * @ApiReturnHeaders(sample="HTTP 204 OK")
   *
   * @return Response
   */
  public static function login()
  {
    try {
      $resp = self::_login(Request::all());
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Type Error':
          return Re::BadRequest($e->getFull());
        case 'Wrong Password':
          return Re::Unauthorized($e->getFull());
        default:
          return Re::BadRequest($e->getFull());
      };
    };
    return Re::Fullfilled();
  }

  public static function _login($data = [])
  {
    passes(array_key_exists('email', $data), new Error('Type Error', 'email required'));
    passes(array_key_exists('password', $data), new Error('Type Error', 'password required'));
    $remember = $data['remember'] ?? false;
    sleep(1);
    $ip = !empty($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
    if (!Auth::attempt([
      'email' => $data['email'],
      'password' => $data['password'],
    ], $remember)) {
      event(new UserLoginFail($data['email'], $data['password'], $ip));
      throw new Error('Wrong Password');
    }
    $user = Auth::user();
    event(new UserLoginSuccess($user, $ip));
    return;
  }

  /**
   * @ApiDescription(section="User", description="Log out user")
   * @ApiMethod(type="post")
   * @ApiRoute(name="/api/users/logout")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiReturnHeaders(sample="HTTP 204 OK")
   *
   * Store a newly created resource in storage. (need to implement)
   *
   * @return Response
   */
  public static function logout()
  {
    self::_logout();
    return Re::Fullfilled();
  }

  public static function _logout()
  {
    Auth::logout();
    return null;
  }

  /**
   *
   */
  public static function userPosts()
  {
    $resp = self::_userPosts();
    return Re::Success($resp);
  }

  public static function _userPosts()
  {
    $posts = Post::full()->byUser()->querify(Request::query())->get();
    return $posts;
  }

  /**
   *
   */
  public static function userCategories()
  {
    $resp = self::_userCategories();
    return Re::Success($resp);
  }

  public static function _userCategories()
  {
    $categories = Category::with(['posts'])->whereHas('posts', function ($post) {
      $post->byUser();
    })->pluck('name')->toArray();
    return self::__sortByCount($categories);
  }

  /**
   * @ApiDescription(section="User", description="Get user tags")
   * @ApiMethod(type="get")
   * @ApiRoute(name="/api/users/tags")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   *
   * @return Response
   */
  public static function userTags()
  {
    $resp = self::_userTags();
    return Re::Success($resp);
  }

  public static function _userTags()
  {
    $tags = Tag::with(['posts'])->whereHas('posts', function ($post) {
      $post->byUser();
    })->pluck('name')->toArray();
    return self::__sortByCount($tags);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public static function update()
  {
    try {
      $resp = self::_update(Request::all());
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Forbidden':
          return Re::Forbidden();
        case 'Type Error':
          return Re::BadRequest($e->getFull());
        case "uid doesn't match":
          return Re::BadRequest("uid doesn't match");
        default:
          return Re::BadRequest($e->getFull());
      }
    }
    return Re::Fullfilled();
  }

  public static function _update($data)
  {
    self::mustBeUser();
    if (empty($data)) {
      throw new Error('Type Error', 'data required');
    };
    if (!array_key_exists('uid', $data)) {
      throw new Error('Type Error', 'uid required');
    };

    $user = Auth::user();

    if ($user->uid !== $data["uid"]) {
      throw new Error("uid doesn't match");
    }

    if (array_key_exists('name', $data)) {
      $user->name = $data["name"];
    };
    if (array_key_exists('email', $data)) {
      $user->email = $data["email"];
    };
    if (array_key_exists('password', $data)) {
      $user->password = bcrypt($data['password']);
    };
    $user->save();
    return true;
  }

  /**
   * @ApiDescription(section="User", description="Log out user")
   * @ApiMethod(type="delete")
   * @ApiRoute(name="/api/users/{id}")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="integer", nullable=false, description="User id")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   *
   * @param  int  $id
   * @return Response
   */
  public static function destroy($id)
  {
    try {
      $resp = self::_destroy($id);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Forbidden':
          return Re::Forbidden();
        default:
          return Re::BadRequest($e->getFull());
      };
    };
    return Re::Fullfilled();
  }

  public static function _destroy(int $id)
  {
    self::mustBeUser();
    passes($id === Auth::user()->id, new Error('Forbidden'));

    Auth::user()->delete();
    return null;
  }

  /**
   * @ApiDescription(section="User", description="Log out user")
   * @ApiMethod(type="post")
   * @ApiRoute(name="/api/users/reset_request")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="email", type="string", nullable=false, description="User email to reset")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   *
   * @param  int  $id
   * @return Response
   */
  public static function reset_request()
  {
    try {
      $resp = self::_reset_request(Request::all());
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Email required':
          return Re::BadRequest("Email required");
        case 'User not found':
          return Re::BadRequest("User not found");
        default:
          return Re::BadRequest($e->getFull());
      };
    };
    return Re::Fullfilled();
  }

  public static function _reset_request($data)
  {
    passes(!empty($data), new Error('Type Error', 'email required'));
    passes(!array_key_exists('email', $data), new Error('Type Error', 'email required'));

    $user = User::where('email', $data['email'])->first();
    passes(!empty($user), new Error('User not found'));

    $host = Request::server("HTTP_HOST");
    $hash = urlencode(self::__generateUserHash($user));
    $link = "http://{$host}/users/reset_password?email={$data['email']}&hash={$hash}";

    $message = implode("\r\n", [
      'Reset your password by following this link:',
      $link,
    ]);

    $headers = "From: no-reply@${host}\n";

    mail($data['email'], 'Password reset confirmation', $message, $headers);

    return null;
  }

  /**
   * @ApiDescription(section="User", description="Log out user")
   * @ApiMethod(type="post")
   * @ApiRoute(name="/api/users/password_restore")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="email", type="string", nullable=false, description="User email")
   * @ApiParams(name="hash", type="string", nullable=false, description="hash given with email")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   *
   * @return Response
   */
  public static function password_restore()
  {
    try {
      $resp = self::_password_restore(Request::all());
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Type Error':
          return Re::BadRequest($e->getFull());
        case 'User not found':
          return Re::BadRequest("No user with such email");
        case 'Hash invalid':
          return Re::BadRequest($e->getFull());
        default:
          return Re::BadRequest($e->getFull());
      }
    }
    return Re::FullFilled();
  }

  public static function _password_restore($data)
  {
    passes(!empty($data), new Error('Type Error', 'data empty'));
    passes(array_key_exists('email', $data), new Error('Type Error', 'data.email required'));

    $user = User::where('email', $data['email'])->first();

    passes(!empty($user), new Error("User not found"));
    passes($data['hash'] === self::__generateUserHash($user), new Error('Hash invalid'));

    if (!array_key_exists('password', $data)) {
      $user->password = bcrypt($data['password']);
    };
    $user->save();
    return true;
  }

  public static function listApiKeys()
  {
    return Re::Success(static::_listApiKeys());
  }

  public static function _listApiKeys()
  {
    return \Auth::user()->api_keys()->get();
  }

  public static function getApiKey($id)
  {
    try {
      return Re::Success(static::_getApiKey($id));
    } catch (\Exception $e) {
      switch ($e->getMessage()) {
        case "Api key not found":
          return Re::NotFound("Api key not found");
        default:
          throw $e;
      };
    };
  }

  public static function _getApiKey($id)
  {
    $key = \Auth::user()->api_keys()->where("id", $id)->first();
    if ($key == null) {
      throw new \Exception("Api key not found");
    }
    return $key;
  }

  public static function createApiKey()
  {
    try {
      $description = Request::post("description");
      $id = self::_createApiKey($description);
      return Re::Created([
        "id" => $id,
      ]);
    } catch (\Exception $e) {
      switch ($e->getMessage()) {
        case "Given description already exists":
          return Re::BadRequest($e->getMessage());
          break;
        default:
          throw $e;
      }
    }
  }

  public static function _createApiKey($description)
  {
    $user = \Auth::user();
    $user->createApiKey($description);
    return $user->api_keys()->where("description", $description)->first()->id;
  }

  public static function updateApiKey($id)
  {
    try {
      $description = Request::post("description");
      static::_updateApiKey($id, $description);
      return Re::Fullfilled();
    } catch (\Exception $e) {
      switch ($e->getMessage()) {
        case "Description already exists":
          return Re::BadRequest($e->getMessage());
          break;
        default:
          throw $e;
      }
    }
  }

  public static function _updateApiKey($id, $description)
  {
    $user = \Auth::user();
    $key = \Auth::user()->api_keys()->where("id", $id)->first();
    $key->setDescription($description);
  }

  public static function regenerateApiKey($id)
  {
    $key = static::_regenerateApiKey($id);
    return Re::Success($key);
  }

  public static function _regenerateApiKey($id)
  {
    $key = \Auth::user()->api_keys()->where("id", $id)->first();
    $key->regenerate();
    return $key;
  }

  public static function revokeApiKey($id)
  {
    static::_revokeApiKey($id);
    return Re::Fullfilled();
  }

  public static function _revokeApiKey($id)
  {
    $keys = \Auth::user()->api_keys()->where([
      ["id", $id],
      ["description", "!=", "mucha:apikey"],
    ]);

    if ($keys->count() === 0) {
      throw new Error("id doesn't exists or is reserved");
    }

    $keys->delete();
  }
}
