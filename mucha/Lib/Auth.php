<?php

namespace Mucha\Lib;

use Illuminate\Support\Facades\Auth as FacadesAuth;
use Mucha\Models\User;

class Auth
{
  public static function user(): User | null
  {
    return FacadesAuth::user();
  }

  public static function attempt($data)
  {
    return FacadesAuth::attempt($data);
  }

  public static function logout()
  {
    return FacadesAuth::logout();
  }
}
