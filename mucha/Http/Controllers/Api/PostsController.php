<?php

namespace Mucha\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Exceptions\ExtException;
use Mucha\Http\Controllers\Api\ApiController;
use Mucha\Lib\RestResponse as Re;
use Mucha\Models\Post;

class PostsController extends ApiController
{
  /**
   * @ApiDescription(section="Posts", description="Show posts")
   * @ApiMethod(type="get")
   * @ApiRoute(name="/api/posts/")
   * @ApiParams(name="skip", type="string", nullable=true, description="Offset")
   * @ApiParams(name="limit", type="string", nullable=false, description="Limit output")
   * @ApiParams(name="order", type="string", nullable=false, description="Order posts.by")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function get(Request $request)
  {
    return Re::Success(self::_get($request->query()));
  }

  public static function _get($query = [])
  {
    $posts = Post::full()->allowed()->querify($query, ['skip' => true]);
    if (!array_key_exists('total', $query)) {
      $posts = $posts->get();
    };
    return $posts;
  }

  public static function _getPublic()
  {
    $posts = Post::full()->public()->querify([])->get();
    return $posts;
  }

  /**
   * @ApiDescription(section="Posts", description="Show post")
   * @ApiMethod(type="get")
   * @ApiRoute(name="/api/posts/{id}")
   * @ApiParams(name="id", type="integer", nullable=false, description="Post id")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   *
   */
  public static function show($id)
  {
    $post = Post::full()->where('id', '=', $id)->allowed()->first();
    passes(!empty($post), ExtException::exposed('Post not found', 404));
    return Re::Success($post);
  }

  public static function _showBySlug($slug, $category = null)
  {
    $post = Post::full();
    if ($category !== null) {
      $post = $post->whereHas('categories', function ($q) use ($category) {
        return $q->where('slug', $category);
      });
    };
    $post = $post->where('slug', '=', $slug)->allowed()->first();
    passes(!empty($post), ExtException::exposed('Post not found', 404));

    return $post;
  }

  public static function search(Request $request)
  {
    return Re::Success(self::_search($request->query->get("q")));
  }

  public static function _search($str)
  {
    passes(strlen($str) > 2, ExtException::exposed("Length too short", 400));
    $posts = Post::allowed()->whereHas('index', function ($index) use ($str) {
      $index->where('value', "like", "%{$str}%");
    })->orderBy('published_at', 'desc')->full()->get();
    return $posts;
  }

  /**
   * @ApiDescription(section="Posts", description="Create post")
   * @ApiMethod(type="post")
   * @ApiRoute(name="/api/posts")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="post", type="object", nullable=false, description="Post data")
   * @ApiReturnHeaders(sample="HTTP 201 OK")
   *
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public static function store(Request $request)
  {
    return Re::Created(self::_store($request->post));
  }

  public static function _store($post)
  {
    $post = Post::fromArray($post);
    $post->saveFull();
    return $post;
  }

  /**
   * @ApiDescription(section="Posts", description="Update post")
   * @ApiMethod(type="put")
   * @ApiRoute(name="/api/posts/{id}")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="id", type="integer", nullable=false, description="Post id to update")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="post", type="object", nullable=false, description="Post")
   * @ApiReturnHeaders(sample="HTTP 201 OK")
   *
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public static function update(Request $request, int $id)
  {
    $post = $request->post;
    self::_update($id, $post);
    return Re::Fullfilled();
  }

  public static function _update($id, $data = [])
  {
    $post       = Post::find($id);
    $data['id'] = $post->id;

    passes($post->user->id === Auth::user()->id, ExtException::exposed('Forbidden', 403));

    $updatedPost = Post::fromArray($data);
    $updatedPost->saveFull();

    return;
  }

  /**
   * @ApiDescription(section="Posts", description="Delete post")
   * @ApiMethod(type="delete")
   * @ApiRoute(name="/api/posts/{id}")
   * @ApiHeaders(name="HTTP_X-CSRF-TOKEN", type="string", nullable=false, description="csrf token")
   * @ApiParams(name="_token", type="string", nullable=false, description="csrf token")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   *
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public static function destroy($id)
  {
    $resp = self::_destroy($id);
    return Re::Success(['deleted' => $resp]);
  }

  public static function _destroy($id)
  {
    $post = Post::find($id);
    $user = Auth::user();
    passes($post->user->id === $user->id, ExtException::exposed('Forbidden', 403));
    $post->delete();
    return $id;
  }
}
