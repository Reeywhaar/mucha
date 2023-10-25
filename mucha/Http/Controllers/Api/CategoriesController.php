<?php

namespace Mucha\Http\Controllers\Api;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Request;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Exceptions\ExtException;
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
    try {
      $req = Request::all();
      $resp = static::_update($slug, $req);
      return Re::Success($resp);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Name not valid':
          throw ExtException::exposed('Category name must contain no symbols except : or -', 400, $e);
        default:
          throw $e;
      }
    }
  }

  public static function _update(string $slug, array $data): Category
  {
    $category = call_user_func([static::$model, "where"], "slug", $slug)->first();
    if ($category === null) {
      throw ExtException::exposed(static::$itemName . " not exists", 400);
    };
    foreach (["name", "title", "description"] as $key) {
      if (array_key_exists($key, $data)) {
        $category->$key = $data[$key];
      };
    };
    $category->save();
    return $category;
  }

  public static function destroy(string $slug)
  {
    $cat = call_user_func([static::$model, "where"], "slug", $slug)->first();
    if ($cat === null) {
      throw ExtException::exposed(static::$itemName . " not exists", 400);
    };
    $cat->delete();
    return Re::fullfilled();
  }
}
