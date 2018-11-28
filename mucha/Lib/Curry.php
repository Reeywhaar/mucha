<?php
namespace Mucha\Lib;

class Curry
{
  public static $pass = null;

  public static function init()
  {
    self::$pass = function () {
    };
  }

  protected static function makeV(callable $fn, int $nArgs, ...$args)
  {
    $tArgs = $args;
    $cb    = function (...$argsb) use (&$fn, &$tArgs, &$cb, $nArgs) {
      $pointer = 0;
      while (in_array(self::$pass, $tArgs, true) && $pointer < count($argsb)) {
        $index         = array_search(self::$pass, $tArgs);
        $tArgs[$index] = $argsb[$pointer];
        $pointer++;
      }
      while ($pointer < count($argsb) && $pointer < count($argsb)) {
        array_push($tArgs, $argsb[$pointer]);
        $pointer++;
      }

      if (count($tArgs) >= $nArgs && !in_array(static::$pass, $tArgs, true)) {
        return call_user_func_array($fn, $tArgs);
      } else {
        return $cb;
      }
    };
    return count($tArgs) >= $nArgs && !in_array(static::$pass, $tArgs, true) ? call_user_func_array($fn, $tArgs) : $cb;
  }

  public static function make(callable $fn, ...$args)
  {
    $rfl   = new \ReflectionFunction(\Closure::fromCallable($fn));
    $nArgs = $rfl->getNumberOfRequiredParameters();
    return static::makeV($fn, $nArgs, ...$args);
  }

  public static function makeN(callable $fn, int $nArgs, ...$args)
  {
    return static::makeV($fn, $nArgs, ...$args);
  }
}

Curry::init();
