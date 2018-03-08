<?php namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Api\UsersController as UserApi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Request;

class UsersController extends \App\Http\Controllers\Controller
{
  public static function login()
  {
    if (!self::isGuest()) {
      return redirect('/dashboard');
    } else {
      return view('back/login');
    };
  }

  public static function logout()
  {
    Auth::logout();
    return redirect('/users/login');
  }

  public static function reset_password()
  {
    return "Not implemented";
    $req = Request::all();
    if (array_key_exists('email', $req) && array_key_exists('hash', $req)) {
      $user = User::where('email', $req['email'])->first();
      if (!empty($user)) {
        if (UserApi::__generateUserHash($user) === $req['hash']) {
          return view('back/backend');
        }
      }
    }
    return view('back/backend');
  }
}
