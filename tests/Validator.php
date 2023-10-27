<?php

namespace Mucha\Tests;

use Illuminate\Database\Eloquent\Model;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Rules\AbstractRule;
use Respect\Validation\Validator as v;

class Validator
{
  public static function init()
  {
    v::with('Mucha\\Tests\\ValidationRules\\');
  }

  public static function __callStatic($name, $arguments)
  {
    if (\method_exists(static::class, $name)) {
      return \call_user_func_array([static::class, $name], $arguments);
    }
    return \call_user_func_array([v::class, $name], $arguments);
  }

  public static function assert(AbstractRule $validator, $obj)
  {
    try {
      $validator->assert($obj);
    } catch (NestedValidationException $e) {
      throw new \AssertionError($e->getFullMessage() . "\n");
    }
  }

  public static function assertModel(AbstractRule $validator, Model $model)
  {
    try {
      $validator->assert(\json_decode($model->toJson()));
    } catch (NestedValidationException $e) {
      throw new \AssertionError($e->getFullMessage() . "\n");
    }
  }

  public static function post(): v
  {
    $v = v
      ::attribute('id', v::intVal(), false)
      ->attribute('title', v::stringType()->notEmpty())
      ->attribute('user', static::user())
      ->attribute('slug', v::stringType()->lowercase()->noWhitespace()->notEmpty())
      ->attribute('body', static::postBody())
      ->attribute('status', static::status())
      ->attribute('script', v::stringType())
      ->attribute('link', v::stringType())
      ->attribute('created_at', v::date())
      ->attribute('updated_at', v::date())
      ->attribute('published_at', v::date())
      ->attribute('categories', v::arrayVal()->length(1, null)->each(static::category()))
      ->attribute('tags', v::arrayVal()->each(static::tag()))
      ->attribute('meta', static::keyValue());

    return $v;
  }

  public static function status(): v
  {
    return v::oneOf(v::equals('draft'), v::equals("published"));
  }

  public static function uid()
  {
    return v::regex('/[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}/');
  }

  public static function user(bool $full = false): v
  {
    return v
      ::attribute('id', v::intType())
      ->attribute('name', v::stringType()->notEmpty())
      ->attribute('email', v::stringType()->notEmpty())
      ->attribute('uid', self::uid(), $full);
  }
  public static function apiKey(): v
  {
    return v
      ::attribute('id', v::intType())
      ->attribute('user_uid', self::uid()->notEmpty())
      ->attribute('key', v::stringType()->notEmpty())
      ->attribute('description', v::stringType()->notEmpty())
      ->attribute('token', v::stringType()->notEmpty());
  }

  public static function postBody(): v
  {
    return v::arrayVal()->length(1, null)->each(static::postBodyPart());
  }

  public static function postBodyPart(): v
  {
    return v::oneOf(
      v::attribute('type', v::equals('img'))
        ->attribute('title', v::stringType()->notEmpty())
        ->attribute('src', v::stringType()->notEmpty())
        ->attribute('alt', v::stringType())
        ->attribute('width', v::optional(v::intType()))
        ->attribute('height', v::optional(v::intType())),
      v::attribute('type', v::equals('text'))
        ->attribute('text', v::stringType())
        ->attribute('formatted', v::stringType()),
      v::attribute('type', v::oneOf(v::equals('embed'), v::equals('video')))
        ->attribute('src', v::stringType()),
      v::attribute('type', v::equals('separator'))
        ->attribute('height', v::intType())
    )->attribute('custom', static::keyValue());
  }

  public static function keyValue(): v
  {
    return v::arrayVal()->each(
      v::attribute('key', v::stringType())
        ->attribute('value', v::optional(v::oneOf(
          v::stringType(),
          v::intVal()
        )))
    );
  }

  public static function category(bool $full = false): v
  {
    return v
      ::attribute('name', v::stringType()->notEmpty())
      ->attribute('slug', v::stringType()->notEmpty())
      ->attribute('link', v::stringType()->notEmpty())
      ->attribute('title', v::optional(v::stringType()), $full)
      ->attribute('description', v::optional(v::stringType()), $full);
  }

  public static function tag(bool $full = false): v
  {
    return v
      ::attribute('name', v::stringType()->notEmpty())
      ->attribute('slug', v::stringType()->notEmpty())
      ->attribute('link', v::stringType()->notEmpty())
      ->attribute('title', v::optional(v::stringType()), $full)
      ->attribute('description', v::optional(v::stringType()), $full);
  }

  public static function directoryTree(): v
  {
    return v::arrayVal()->each(v::stringType());
  }

  public static function file(): v
  {
    return v
      ::attribute('name', v::stringType()->notEmpty())
      ::attribute('dir', v::stringType()->notEmpty())
      ::attribute('extension', v::stringType()->notEmpty())
      ::attribute('url', v::stringType()->notEmpty())
      ::attribute('type', v::oneOf(v::equals("file", "dir")))
      ::attribute('modified', v::intType());
  }
}

Validator::init();
