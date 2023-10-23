<?php

namespace Mucha\Http\Controllers\Api;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Request;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Http\Controllers\Api\ApiController;
use Mucha\Lib\RestResponse as Re;
use Mucha\Models\Category;
use Mucha\Models\Post;

class CategoriesController extends ApiController
{
  protected static $model    = Category::class;
  protected static $table    = "categories";
  protected static $itemName = "Category";

  public static function get()
  {
    $resp = static::_get(Request::all());
    return Re::Success($resp);
  }

  public static function _get($options = []): Collection
  {
    $sortIsValid = function ($sort) {
      $sorts = [
        "name",
        "popularity",
      ];
      $sortString = implode('|', $sorts);
      $sortRegex  = "/^({$sortString})(\.(asc|desc))?$/";
      return !!preg_match($sortRegex, $sort) ? true : false;
    };

    $sort = "popularity.desc";
    if (array_key_exists('sort', $options) && $sortIsValid($options["sort"])) {
      $sort = $options["sort"];
    }
    if ($sort === "popularity") {
      $sort = "popularity.desc";
    }
    if ($sort === "name") {
      $sort = "name.asc";
    }
    $sortOptions = explode(".", $sort);
    $entities    = call_user_func([static::$model, "sortedBy"], $sortOptions[0], $sortOptions[1]);
    return $entities;
  }

  public static function show($slug)
  {
    $resp = static::_show($slug, Request::query());
    if ($resp["posts"]->count() < 1) {
      return Re::NotFound([]);
    }

    return Re::Success($resp);
  }

  public static function _show($slug, $query = [])
  {
    $posts = Post::full()->allowed()->whereHas(static::$table, function ($q) use ($slug) {
      $q->where('slug', $slug);
    })->querify($query);

    if (!array_key_exists('total', $query)) {
      $posts = $posts->get();
    }

    return [
      "meta"  => call_user_func([static::$model, "where"], "slug", $slug)->first(),
      "posts" => $posts,
    ];
  }

  public static function update($slug)
  {
    $req = Request::all();
    try {
      $resp = static::_update($slug, $req);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case static::$itemName . " not exists":
          return Re::BadRequest(static::$itemName . " not exists");
        case 'Name not valid':
          return Re::BadRequest('category name must contain no symbols except : or -');
        default:
          return Re::BadRequest($e->getFull());
      }
    }
    return Re::Success($resp);
  }

  public static function _update(string $slug, array $data): Category
  {
    $category = call_user_func([static::$model, "where"], "slug", $slug)->first();
    if ($category === null) {
      throw new Error(static::$itemName . " not exists");
    };
    foreach (["name", "title", "description"] as $key) {
      if (array_key_exists($key, $data)) {
        $category->$key = $data[$key];
      };
    };
    $category->save();
    return $category;
  }

  public static function destroy(string $slug): Re
  {
    try {
      static::_destroy($slug);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case static::$itemName . " not exists":
          return Re::BadRequest(static::$itemName . " not exists");
        default:
          return Re::BadRequest($e->getFull());
      }
    }
    return Re::fullfilled();
  }

  public static function _destroy($slug)
  {
    $cat = call_user_func([static::$model, "where"], "slug", $slug)->first();
    if ($cat === null) {
      throw new Error(static::$itemName . " not exists");
    };
    $cat->delete();
  }
}
