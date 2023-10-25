<?php

namespace Mucha\Http\Controllers\Backend;

use Illuminate\Support\Facades\Request;
use Mucha\Http\Controllers\Api\UsersController as UserApi;
use Mucha\Models\User;

class UsersController extends \Mucha\Http\Controllers\Controller
{
  public static function login()
  {
    if (self::isUser()) {
      return redirect('/dashboard');
    } else {
      return view('back/login');
    };
  }

  public static function logout()
  {
    UserApi::_logout();
    return redirect('/users/login');
  }

  public static function reset_password()
  {
    return "Not implemented";
    $req = Request::all();
    if (array_key_exists('email', $req) && array_key_exists('hash', $req)) {
      $user = User::where('email', $req['email'])->first();
      if (!empty($user)) {
        if (UserApi::generateUserHash($user) === $req['hash']) {
          return view('back/backend');
        }
      }
    }
    return view('back/backend');
  }
}
