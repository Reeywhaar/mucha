<?php

namespace Mucha\Lib;

use Illuminate\Support\Facades\Auth as FacadesAuth;
use Mucha\Models\User;

class Auth extends FacadesAuth
{
  public static function user(): User | null
  {
    return FacadesAuth::user();
  }
}
