<?php

namespace Mucha\Http\Controllers\Front;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\App;
use Mucha\Exceptions\ExtException;
use Mucha\Http\Controllers\Controller;
use Throwable;
use \Mucha\Http\Controllers\Api\CategoriesController as Categories;
use \Mucha\Http\Controllers\Api\PostsController as Posts;
use \Mucha\Http\Controllers\Api\TagsController as Tags;

class PostsController extends Controller
{
  use \Mucha\Traits\Paginatable;

  public static function index()
  {
    return self::category('front-page');
  }

  public static function page($page = 1)
  {
    return self::category('front-page', $page);
  }

  public static function all($page = 1)
  {
    try {
      $posts = Posts::_get([
        'limit' => Config::get("app.posts_per_page"),
        'skip'  => (intval($page) - 1) * Config::get("app.posts_per_page"),
      ]);
    } catch (Throwable $e) {
      switch ($e->getMessage()) {
        case 'Not found':
          App::abort(404, 'Not Found');
          break;
        default:
          throw $e;
          break;
      }
    }
    if (count($posts) < 1) {
      App::abort(404, 'Not Found');
    }
    $pagination       = self::paginate(intval($page), Config::get("app.posts_per_page"), Posts::_get(['total' => true])['total'], url('/') . '/all/page/%d');
    $data             = ['posts' => $posts];
    $data['category'] = 'all';
    if ($pagination['total'] > 1) {
      $data['pagination'] = $pagination;
    }
    return view('front/index', $data);
  }

  public static function category($category, $page = 1)
  {
    if (empty($category)) {
      App::abort(404, 'Category not Found');
    };
    try {
      $request = Categories::_show($category, [
        'limit' => Config::get("app.posts_per_page"),
        'skip'  => (intval($page) - 1) * Config::get("app.posts_per_page"),
      ]);
    } catch (Throwable $e) {
      if ($e->getMessage() === "Invalid slug") {
        App::abort(404, 'Not Found');
      };
      throw $e;
    }
    if (count($request["posts"]) < 1 && $page === 1) {
      return self::showPost($category);
    }

    if (count($request["posts"]) < 1) {
      App::abort(404, 'Not Found');
    }

    $data = [
      "posts"       => $request["posts"],
      "category"    => $category,
      "categories"  => Categories::_get(),
      "title"       => $request["meta"]->title,
      "description" => $request["meta"]->description,
      "pagination"  => pipe(
        self::paginate(
          intval($page),
          Config::get("app.posts_per_page"),
          Categories::_show($category, ['total' => true])["posts"]['total'],
          $request["meta"]->link . '/page/%d'
        ),
        function ($pagination) {
          return $pagination['total'] > 1 ? $pagination : null;
        }
      ),
    ];
    return view('front/index', $data);
  }

  public static function tags($slug, $page = 1)
  {
    if (empty($slug)) {
      App::abort(404, 'Tag not Found');
    }

    $request = Tags::_show($slug, [
      'limit' => Config::get("app.posts_per_page"),
      'skip'  => (intval($page) - 1) * Config::get("app.posts_per_page"),
    ]);
    if (count($request["posts"]) < 1) {
      App::abort(404, 'Tag not found');
    }

    $data = [
      'posts'       => $request["posts"],
      'title'       => $request["meta"]->title,
      'description' => $request["meta"]->description,
      "pagination"  => pipe(
        self::paginate(
          intval($page),
          Config::get("app.posts_per_page"),
          Tags::_show($slug, ['total' => true])["posts"]["total"],
          $request["meta"]->link . '/page/%d'
        ),
        function ($pagination) {
          return $pagination['total'] > 1 ? $pagination : null;
        }
      ),
    ];

    return view('front/index', $data);
  }

  public static function showPostWithCategory($category, $slug)
  {
    return redirect("/$slug");
  }

  public static function showPost($slug)
  {
    try {
      $post = Posts::_showBySlug($slug);
      $data = [
        "post"  => $post,
        "title" => $post->title,
      ];
      return view('front/show-post', $data);
    } catch (ExtException $e) {
      if ($e->getCode() === 404) {
        App::abort(404, $e->getMessage());
      }
      throw $e;
    }
  }

  public static function search(Request $req)
  {
    $search = $req->get("q");
    try {
      $posts = Posts::_search($search);
    } catch (ExtException $e) {
      switch ($e->getMessage()) {
        case 'Length too short':
          return view('front/search/tooshort');
      }
    }
    if ($posts->count() === 0) {
      return view('front/search/empty');
    };
    return view('front/index', ["posts" => $posts, "title" => "Search \"{$search}\""]);
  }
}
