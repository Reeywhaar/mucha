<?php

namespace Mucha\Tests\Unit\Models;

use Mucha\Lib\Auth;
use Mucha\Models\Post;
use Mucha\Models\User;
use Mucha\Tests\TestCase;
use Mucha\Tests\Validator as v;

class PostTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testBasic()
  {
    $p = new Post([
      "title" => "Test Post",
    ]);
    $this->assertEquals("Test Post", $p->title);
  }

  public function testFromArray()
  {
    Auth::login(User::first());
    $p = Post::fromArray([
      "title"      => "Test Post",
      "slug"       => "test-post",
      "body"       => [
        [
          "type"   => "text",
          "text"   => "test text",
          "custom" => [
            [
              "key"   => "test",
              "value" => "test value",
            ],
          ],
        ],
      ],
      "status"     => "draft",
      "categories" => ["Front Page"],
      "tags"       => ["Duck", "Weather", "Muddy Colors"],
    ]);
    v::assertModel(v::post(), $p);
    $this->assertEquals(Auth::user(), $p->user);
    $this->assertEquals("Test Post", $p->title);
    $this->assertEquals("test-post", $p->slug);
    $this->assertCount(1, $p->body);
    $this->assertTrue($p->body[0]->custom->has('test'));
    $this->assertEquals("test value", $p->body[0]->custom->get('test'));
    $this->assertCount(1, $p->categories);
    $this->assertCount(3, $p->tags);
  }

  public function testFromArrayUpdate()
  {
    Auth::login(User::first());
    $user = Auth::user();
    $id   = $user->posts()->first()->id;
    $p    = Post::fromArray([
      "id"         => $id,
      "title"      => "Test Post",
      "slug"       => "test-post",
      "body"       => [
        [
          "type" => "text",
          "text" => "test text",
        ],
      ],
      "status"     => "draft",
      "categories" => ["Front Page"],
      "tags"       => ["Duck", "Weather", "Muddy Colors"],
    ]);
    v::assertModel(v::post(), $p);
    $this->assertEquals(Auth::user(), $p->user);
    $this->assertEquals("Test Post", $p->title);
    $this->assertEquals("test-post", $p->slug);
    $this->assertCount(1, $p->body);
    $this->assertCount(1, $p->categories);
    $this->assertCount(3, $p->tags);
  }

  public function testFromArrayAnotherUserFail()
  {
    $user = User::first();
    Auth::login($user);
    $anotherUser = User::where("id", "!=", $user->id)->first();
    $id          = $anotherUser->posts()->first()->id;

    $this->expectExceptionMessage("Trying to edit post of another user");
    $p = Post::fromArray([
      "id"         => $id,
      "title"      => "Test Post",
      "slug"       => "test-post",
      "body"       => [
        [
          "type" => "text",
          "text" => "test text",
        ],
      ],
      "status"     => "draft",
      "categories" => ["Front Page"],
      "tags"       => ["Duck", "Weather", "Muddy Colors"],
    ]);
  }

  public function testSlugExists()
  {
    Auth::login(User::first());
    $tp = Post::first();

    $this->expectExceptionMessage("Slug exists");
    $p = Post::fromArray([
      "title"      => "Test Post",
      "slug"       => $tp->slug,
      "body"       => [
        [
          "type" => "text",
          "text" => "test text",
        ],
      ],
      "status"     => "draft",
      "categories" => ["Front Page"],
      "tags"       => ["Duck", "Weather", "Muddy Colors"],
    ]);
  }

  public function testSlugExistsButItsFine()
  {
    Auth::login(User::first());
    $user = Auth::user();
    $post = $user->posts()->first();
    $p    = Post::fromArray([
      "id"         => $post->id,
      "title"      => "Test Post",
      "slug"       => $post->slug,
      "body"       => [
        [
          "type" => "text",
          "text" => "test text",
        ],
      ],
      "status"     => "draft",
      "categories" => ["Front Page"],
      "tags"       => ["Duck", "Weather", "Muddy Colors"],
    ]);
    $this->assertTrue(!!$p);
  }

  public function testSaveFull()
  {
    Auth::login(User::first());
    $p = Post::fromArray([
      "title"      => "Test Post",
      "slug"       => "test-post",
      "body"       => [
        [
          "type" => "text",
          "text" => "test text",
        ],
      ],
      "status"     => "draft",
      "categories" => ["Front Page"],
      "tags"       => ["Duck", "Weather", "Muddy Colors"],
    ]);
    $p->saveFull();
    v::assertModel(v::post(), $p);
    $this->assertTrue($p->exists);
    $this->assertEquals("Front Page", $p->categories[0]->name);
    $this->assertEquals("Duck", $p->tags[0]->name);
    $this->assertEquals("Weather", $p->tags[1]->name);
    $this->assertEquals("Muddy Colors", $p->tags[2]->name);
  }

  public function testPostMeta()
  {
    $post       = Post::first();
    $post->meta = [
      [
        "key"   => "announcement",
        "value" => true,
      ],
    ];

    $this->assertTrue($post->meta->has("announcement"));
    $this->assertEquals($post->meta->get("announcement"), true);
  }
}
