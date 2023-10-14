<?php namespace Mucha\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Http\Controllers\Api\ApiController;
use Mucha\Lib\RestResponse as Re;
use Mucha\Models\Post;
use Mucha\Models\User;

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
    try {
      $resp = self::_show($id);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Post not found':
          return Re::NotFound();
        default:
          return Re::BadRequest($e->getFull());
      };
    };
    return Re::Success($resp);
  }

  public static function _show($id)
  {
    $posts = Post::full()->where('id', '=', $id)->allowed()->get();
    passes(!empty($posts), new Error('Post not found'));
    return $posts;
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
    passes(!empty($post), new Error('Post not found'));

    return $post;
  }

  public static function search(Request $request)
  {
    try {
      $resp = self::_search($request->query->get("q"));
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Length too short':
          return Re::BadRequest("Search length too short");
        default:
          return Re::BadRequest($e->getFull());
      }
    }

    return Re::Success($resp);
  }

  public static function _search($str)
  {
    passes(strlen($str) > 2, new Error("Length too short"));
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
    try {
      $resp = self::_store($request->post);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case "Slug exists":
          return Re::Conflict($e->getFull());
        case "Trying to edit post of another user":
          return Re::Conflict($e->getFull());
        default:
          return Re::BadRequest($e->getFull());
      };
    };
    return Re::Created($resp);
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
    try {
      self::_update($id, $post);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Forbidden':
          return Re::Forbidden();
        case 'Conflict':
          return Re::Conflict($e->getFull());
        case 'Body not valid':
          return Re::BadRequest($e->getFull());
        case 'Wrong Data':
          return Re::BadRequest($e->getFull());
        default:
          return Re::BadRequest($e->getFull());
      };
    };
    return Re::Fullfilled();
  }

  public static function _update($id, $data = [])
  {
    $post       = Post::find($id);
    $data['id'] = $post->id;

    passes($post->user->id === Auth::user()->id, new Error('Forbidden'));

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
    try {
      $resp = self::_destroy($id);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Forbidden':
          return Re::Forbidden();
        default:
          return Re::BadRequest($e->getFull());
      };
    };
    return Re::Success(['deleted' => $resp]);
  }

  public static function _destroy($id)
  {
    $post = Post::find($id);
    $user = Auth::user();
    passes($post->user->id === $user->id, new Error('Forbidden'));
    $post->delete();
    return $id;
  }
}
