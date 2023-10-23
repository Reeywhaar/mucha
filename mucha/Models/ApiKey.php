<?php

namespace Mucha\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApiKey extends Model
{
  public $timestamps  = false;
  protected $table    = 'users_api_keys';
  protected $appends  = ["token"];
  protected $fillable = ["user_uid", "key", "description"];

  public function getTokenAttribute()
  {
    return base64_encode($this->attributes["user_uid"] . ":" . $this->attributes["key"]);
  }

  private static function generate($uid): string
  {
    $key    = Hash::make(Str::random(20));
    $exists = function ($key) use ($uid) {
      $pair = static::query()->where([
        ["user_uid", $uid],
        ["key", $key],
      ])->exists();
      return $pair;
    };
    while ($exists($key)) {
      $key = Hash::make(Str::random(20));
    }
    return $key;
  }

  public function regenerate(): string
  {
    $this->key = static::generate($this->user_uid);
    $this->save();
    return $this;
  }

  public function getIsMainAttribute(): bool
  {
    return $this->description === Config::get("auth.api_key_name");
  }

  public function setDescription($description): string
  {
    if (static::query()->where([
      ["description", $description],
      ["user_uid", $this->user_uid],
    ])->exists()) {
      throw new \Exception("Description already exists");
    }

    if ($this->description === Config::get("auth.api_key_name")) {
      throw new \Exception("Cannot change reserved key");
    }

    $this->description = $description;
    $this->save();
    return $this;
  }

  public static function create(string $uid, string $description): self
  {
    if (static::query()->where([
      ["description", $description],
      ["user_uid", $uid],
    ])->exists()) {
      throw new \Exception("Key already exists");
    }

    return static::query()->create([
      "user_uid"    => $uid,
      "key"         => self::generate($uid),
      "description" => $description,
    ]);
  }
}
