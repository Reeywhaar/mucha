<?php

namespace Mucha\Tests\Feature\Api;

use Mucha\Models\Post;
use Mucha\Models\Tag;
use Mucha\Tests\Validator as v;

class TagTest extends CategoryTest
{
  use \Mucha\Tests\SeedDatabase;

  protected static $url            = "/api/tags";
  protected static $itemName       = "tag";
  protected static $itemNamePlural = "tags";
  protected static $model          = Tag::class;

  public function testGetMultipleTags()
  {
    $post = Post::allowed()->first();
    if ($post->tags()->count() < 2) {
      $post->tags()->sync([
        Tag::firstOrCreate([
          "name" => "Earth",
        ])->id,
        Tag::firstOrCreate([
          "name" => "Wood",
        ])->id,
        Tag::firstOrCreate([
          "name" => "Master",
        ])->id,
      ]);
    }
    $tags = $post->tags()->get()->map(function ($tag) {
      return $tag->slug;
    })->take(2);
    $call = $this->callAjax("GET", "/api/tags/" . $tags->implode("&"));
    $call->assertStatus(200);
    $content = \json_decode($call->getContent());

    $entityContentValidator = v
      ::attribute('meta', v::arrayVal()->each(v::tag(true))->length(2, 2))
      ->attribute('posts', v::arrayVal()->each(v::post())->length(1, null)->sorted(function ($post) {
        return strtotime($post->published_at);
      }, false));
    v::assert($entityContentValidator, $content);

    array_map(function ($post) use ($tags) {
      $this->assertTrue(count($post->tags) >= 2);
      $tagsList = collect($post->tags)->pluck("slug");
      $this->assertTrue($tagsList->contains($tags[0]) && $tagsList->contains($tags[1]));
    }, $content->posts);
  }

  public function testGetMultipleTagsWhereOneNotExists()
  {
    $call = $this->callAjax("GET", "/api/tags/cherry&blossom");
    $call->assertStatus(404);
    $content = json_decode($call->getContent());
    $this->assertEquals("Slug cherry doesn't exists", $content->message);
    $this->assertEquals(404, $content->code);
  }
}
