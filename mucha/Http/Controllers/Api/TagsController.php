<?php

namespace Mucha\Http\Controllers\Api;

use Mucha\Exceptions\ExtException;
use Mucha\Lib\RestResponse as Re;
use Mucha\Models\Post;
use Mucha\Models\Tag;

class TagsController extends CategoriesController
{
  protected static $model    = Tag::class;
  protected static $table    = "tags";
  protected static $itemName = "Tag";

  public static function showMultiple($tags)
  {
    $tags = explode("&", $tags);
    try {
      $resp = static::_showMultiple($tags);
      return Re::Success($resp);
    } catch (ExtException $e) {
      switch ($e->getMessage()) {
        case "Slug doesn't exists":
          return Re::NotFound("Tag \"{$e->getContext()}\" doesn't exists");
        default:
          throw $e;
      }
    }
  }

  public static function _showMultiple(array $tags)
  {
    $meta = collect($tags)->map(function ($tagName) {
      $tag = Tag::where("slug", $tagName)->first();
      if ($tag === null) {
        throw new ExtException("Slug doesn't exists", $tagName);
      }
      return $tag;
    });

    $posts = Post::full()->allowed();
    foreach ($tags as $tag) {
      $posts = $posts->whereHas('tags', function ($query) use ($tag) {
        return $query->where('slug', $tag);
      });
    }
    $posts = $posts->orderByDesc('published_at')->get();
    return [
      "meta"  => $meta,
      "posts" => $posts,
    ];
  }
}
