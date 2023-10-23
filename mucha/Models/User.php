<?php

namespace Mucha\Models;

use Illuminate\Foundation\Auth\User as BaseUser;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Config;
use Mucha\Models\ApiKey;
use Mucha\Models\Post;
use Ramsey\Uuid\Uuid;

class User extends BaseUser
{
  use Notifiable;
  public $timestamps  = false;
  protected $table    = 'users';
  protected $fillable = ["name", "password", "email"];
  protected $hidden   = ['password', 'remember_token', "uid", "api_keys"];

  public function posts()
  {
    return $this->hasMany(Post::class);
  }

  public function api_keys()
  {
    return $this->hasMany(ApiKey::class, "user_uid", "uid");
  }

  public static function create(array $attributes = [])
  {
    $attributes['uid'] = (Uuid::uuid4())->toString();
    $user              = static::query()->create($attributes);
    Apikey::create($user->uid, Config::get("auth.api_key_name"));
    return $user;
  }

  public function getMainApiKey()
  {
    return $this->api_keys()->where([
      "user_uid"    => $this->uid,
      "description" => Config::get("auth.api_key_name"),
    ])->first();
  }

  public function getMainToken()
  {
    return $this->getMainApiKey()->token;
  }

  public function createApiKey(string $description)
  {
    if ($this->api_keys()->where("description", $description)->exists()) {
      throw new \Exception("Given description already exists");
    }

    $key = ApiKey::create($this->uid, $description);
    return $this;
  }
}
