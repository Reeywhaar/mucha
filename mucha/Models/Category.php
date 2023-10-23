<?php

namespace Mucha\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Lib\Curry;
use Mucha\Lib\Tools;
use Mucha\Models\Post;

class Category extends Model
{
  public $timestamps       = false;
  protected $hidden        = ['pivot'];
  protected $appends       = ['link'];
  protected $guarded       = [];
  protected static $entity = "category";

  public function setNameAttribute($value)
  {
    $this->attributes['slug'] = Tools::slugify($value);
    $this->attributes['name'] = ucwords($value);
  }

  public function getLinkAttribute()
  {
    if ($this->attributes['name'] === "Front Page") {
      return url("/");
    }

    return route('showCategory', $this->attributes['slug']);
  }

  public function posts()
  {
    return $this->belongsToMany(Post::class, "post_" . static::$entity);
  }

  public static function sortedByPopularity($direction = "desc")
  {
    return pipe(
      DB::table("post_" . static::$entity)->get()->reduce(function ($result, $item) {
        $ekey = static::$entity . "_id";
        $key  = $item->$ekey;
        if (!array_key_exists($key, $result)) {
          $result[$key] = 0;
        }
        $result[$key]++;
        return $result;
      }, []),
      function ($arr) {
        $narr = $arr;
        arsort($narr);
        return $narr;
      },
      Curry::make('array_keys'),
      Curry::make('array_map', function ($id) {
        return static::find($id);
      }),
      function ($arr) use ($direction) {
        return $direction === "asc" ? array_reverse($arr) : $arr;
      },
      Curry::makeN('collect', 1)
    );
  }

  public static function sortedByName($direction = "asc")
  {
    return pipe(
      static::get(),
      function ($collection) use ($direction) {
        return $collection->filter(function ($item) {
          return $item->posts()->count() > 0;
        });
      },
      function ($collection) use ($direction) {
        return $direction === "asc" ? $collection->sortBy("name") : $collection->sortByDesc("name");
      },
      function ($collection) {
        return $collection->values();
      }
    );
  }

  public static function sortedBy($sort = "popularity", $direction = "desc")
  {
    switch ($sort) {
      case "popularity":
        return static::sortedByPopularity($direction);
      case "name":
        return static::sortedByName($direction);
      default:
        throw new Error("Invalid sort");
    }
  }
}
