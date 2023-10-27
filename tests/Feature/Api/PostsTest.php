<?php

namespace Mucha\Tests\Feature\Api;

use Mucha\Lib\Auth;
use Mucha\Models\Post;
use Mucha\Models\User;
use Mucha\Tests\TestCase;
use Mucha\Tests\Validator as v;

class PostsTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testGet()
  {
    $call = $this->callAjax('GET', '/api/posts/');
    $call->assertStatus(200);
    $content = \json_decode($call->getContent());
    v::assert(v::arrayVal()->each(v::post())->sorted(function ($post) {
      return strtotime($post->published_at);
    }, false), $content);

    $this->login();
    $call = $this->call('GET', '/api/posts/');
    $call->assertStatus(200);
    $content = \json_decode($call->getContent());
    v::assert(v::arrayVal()->each(v::post())->sorted(function ($post) {
      return strtotime($post->published_at);
    }, false), $content);
  }

  public function testDelete()
  {
    $post = Post::first()->toArray();
    $call = $this->callAjax('delete', '/api/posts/' . $post['id']);
    $call->assertStatus(401);

    $this->login();

    //Test deny remove post of another user
    $post = User::where("id", "!=", $this->user->id)->first()->posts()->first();
    $call = $this->callAjax('delete', '/api/posts/' . $post->id);
    $call->assertStatus(403);

    //test approve of post removal
    $post = Auth::user()->posts()->first();
    $call = $this->callAjax('delete', '/api/posts/' . $post->id);
    $call->assertStatus(200);
  }

  public function testCreate()
  {
    $postExample = [
      'title'        => 'Where Crows Go',
      'slug'         => 'where-crows-go',
      'categories'   => ['New'],
      'body'         => [
        [
          'type'  => 'img',
          'title' => 'Where Crows Go',
          'src'   => '/pics/where-crows-go.jpg',
        ],
        [
          'type'   => 'separator',
          'height' => 20,
          'custom' => [
            [
              "key"   => "width",
              "value" => 75,
            ],
            [
              "key"   => "height",
              "value" => 55,
            ],
          ],
        ],
      ],
      'tags'         => ['Crow', 'Oil', 'Medium'],
      'script'       => '',
      'status'       => 'published',
      "published_at" => date("now"),
    ];

    //test deny unauthorized
    $call = $this->callPost('/api/posts/', ["post" => $postExample]);
    $call->assertStatus(401);

    $this->login();

    //test ok
    $call = $this->callPost('/api/posts/', ["post" => $postExample]);
    $call->assertStatus(201);

    $post = Post::with('categories')->whereSlug('where-crows-go')->first();
    $this->assertEquals('New', $post->categories()->first()->name);
    $this->assertEquals('new', $post->categories()->first()->slug);

    $content = \json_decode($call->getContent());
    v::assert(v::post(), $content);

    //test deny dublicate
    $call = $this->callPost('/api/posts/', ["post" => $postExample]);
    $call->assertStatus(409);
  }

  public function testExist()
  {
    $postExample = [
      'title'        => 'Where Crows Go',
      'slug'         => 'where-crows-go',
      'categories'   => ['New'],
      'body'         => [
        [
          'type'   => 'img',
          'title'  => 'Where Crows Go',
          'src'    => '/pics/where-crows-go.jpg',
          'custom' => [
            [
              "key"   => "width",
              "value" => 75,
            ],
            [
              "key"   => "height",
              "value" => 55,
            ],
          ],
        ],
        [
          'type'   => 'separator',
          'height' => 20,
        ],
      ],
      'tags'         => ['Crow', 'Oil', 'Medium'],
      'script'       => '',
      'status'       => 'published',
      "published_at" => date("now"),
    ];
    $existingPost        = Post::first();
    $postExample['slug'] = $existingPost->slug;

    $this->login();
    $call = $this->callPost('/api/posts/', ["post" => $postExample]);
    $call->assertStatus(409);
    $content = json_decode($call->getContent());
    $this->assertEquals('Slug exists', $content->message);
    $this->assertEquals(409, $content->status);
  }

  public function testUpdate()
  {
    $postExample = [
      'title'        => 'Where Crows Go',
      'slug'         => 'where-crows-go',
      'categories'   => ['New'],
      'body'         => [
        [
          'type'   => 'img',
          'title'  => 'Where Crows Go',
          'src'    => '/pics/where-crows-go.jpg',
          'custom' => [
            [
              "key"   => "width",
              "value" => 75,
            ],
            [
              "key"   => "height",
              "value" => 55,
            ],
          ],
        ],
        [
          'type'   => 'separator',
          'height' => 20,
        ],
      ],
      'tags'         => ['Crow', 'Oil', 'Medium'],
      "script"       => "",
      'status'       => 'published',
      "published_at" => date("now"),
    ];

    $call = $this->callAjax('put', '/api/posts/6', ["post" => $postExample]);
    $call->assertStatus(401);

    $this->login();

    //test deny update of another user post
    $idTest = User::where("id", "!=", $this->user->id)->first()->posts()->first()->id;
    $call   = $this->callAjax('put', '/api/posts/' . $idTest, ["post" => $postExample]);
    $call->assertStatus(403);

    //test ok
    $post        = Post::find(Auth::user()->posts()->first()->id);
    $call        = $this->callAjax('put', '/api/posts/' . $post->id, ["post" => $postExample]);
    $postChanged = Post::find($post->id);

    $call->assertStatus(204);
    $this->assertEquals($postExample['title'], $postChanged['title']);
    $this->assertCount(3, $postChanged['tags'], $postChanged['tags']);
    $tags = $postChanged['tags']->map(function ($v) {
      return $v['name'];
    })->sort()->values()->toArray();
    $orTags = collect($postExample['tags'])->sort()->values()->toArray();
    $this->assertEquals($orTags, $tags, json_encode(['one' => $orTags, 'two' => $tags]));
  }

  public function testSearch()
  {
    $search = array_find_first(explode(" ", Post::first()->title), function ($item) {
      return strlen($item) > 2;
    });
    $call = $this->callAjax("get", "/api/posts/search?q={$search}");
    $call->assertStatus(200, "$search failed");
    $content = \json_decode($call->getContent());
    v::assert(
      v::arrayVal()
        ->each(v::post())
        ->length(1, null)
        ->sorted(function ($x) {
          return \strtotime($x->published_at);
        }, false),
      $content
    );
  }
}
