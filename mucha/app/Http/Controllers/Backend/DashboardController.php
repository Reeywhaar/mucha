<?php namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Api\UsersController as User;
use App\Http\Controllers\Controller as BaseController;
use App\Models\Post;
use Request;

class DashboardController extends BaseController
{
  public function preview()
  {
    $post = Request::all()['post'];
    $post = json_decode($post, true);
    $post = Post::fromArray($post);
    return view('front/show-post', [
      "post" => $post,
      "title" => $post->title,
    ]);
  }

  public static function index()
  {
    $user = User::_get();
    return view('back/backend', [
      "api_key" => $user->getMainToken(),
    ]);
  }
}
