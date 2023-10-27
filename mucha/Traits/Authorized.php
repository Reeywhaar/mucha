<?php

namespace Mucha\Traits;

use Illuminate\Support\Facades\Auth;
use Mucha\Exceptions\ExtException;

trait Authorized
{
  protected static function isGuest(): bool
  {
    if (Auth::check()) {
      return false;
    }
    if (Auth::viaRemember()) {
      return false;
    }
    return true;
  }

  protected static function isUser(): bool
  {
    return !self::isGuest();
  }

  protected static function mustBeUser()
  {
    if (self::isGuest()) {
      throw new ExtException("Unauthorized", 401);
    };
  }
}
