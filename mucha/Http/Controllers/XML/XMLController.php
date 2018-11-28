<?php namespace Mucha\Http\Controllers\XML;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Mucha\Http\Controllers\Api\CategoriesController as Categories;
use Mucha\Http\Controllers\Api\PostsController as Posts;
use Mucha\Http\Controllers\Api\TagsController as Tags;
use Mucha\Http\Controllers\Controller;
use Mucha\Models\Page;

class XMLController extends Controller
{
  protected static $postsLimit = 30;

  public static function rss($category = null)
  {
    if (empty($category)) {
      $posts = Posts::_get([
        'limit' => self::$postsLimit,
        "order" => "created_at.desc",
      ]);
    } else {
      $posts = Categories::_show($category, [
        'limit' => self::$postsLimit,
        "order" => "created_at.desc",
      ])["posts"];
    };
    return (new Response(view('rss/index', ['posts' => $posts]), 200))->header('Content-Type', 'application/rss+xml');
  }

  public static function _sitemap()
  {
    return Cache::remember("sitemap_links", 5, \Closure::fromCallable(['self', "__getSitemap"]));
  }

  private static function __getSitemap()
  {
    $links = [
      url('/'),
      url('/rss'),
      url('/sitemap'),
      url('/sitemap.xml'),
      url('/sitemap.json'),
      url('/all'),
    ];
    $categories = Categories::_get();
    foreach ($categories as $category) {
      array_push($links, url($category->slug));
      array_push($links, url('/rss/' . $category->slug));
    };
    $tags = Tags::_get();
    foreach ($tags as $tag) {
      array_push($links, url('/tag/' . $tag->slug));
    };
    $pages = Page::getPages();
    foreach ($pages as $page) {
      array_push($links, $page->getURL());
    };
    $posts = Posts::_getPublic();
    foreach ($posts as $post) {
      array_push($links, $post['link']);
    };
    return $links;
  }

  public static function sitemapJSON()
  {
    return self::_sitemap();
  }
  public static function sitemapHTTP()
  {
    return view('sitemap.http', ['links' => self::_sitemap()]);
  }
  public static function sitemapXML()
  {
    return (new Response(view('sitemap.xml', ['links' => self::_sitemap()]), 200))->header('Content-Type', 'text/xml');
  }
}
