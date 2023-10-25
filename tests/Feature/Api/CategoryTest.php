<?php

namespace Mucha\Tests\Feature\Api;

use Mucha\Models\Category;
use Mucha\Models\Post;
use Mucha\Tests\TestCase;
use Mucha\Tests\Validator as v;

class CategoryTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  protected static $url            = "/api/categories";
  protected static $itemName       = "category";
  protected static $itemNamePlural = "categories";
  protected static $model          = Category::class;

  public function testGet()
  {
    $call = $this->callAjax("get", static::$url);
    $call->assertStatus(200);
    $content = \json_decode($call->getContent());
    v::assert(v::arrayVal()->each(v::{static::$itemName}(true)), $content);
  }

  public function testGetNotExistant()
  {
    $call = $this->callAjax("get", static::$url . "/ewiuhfiwebciewueiw");
    $call->assertStatus(404);
  }

  public function testGetParticular()
  {
    $slug = Post::where('status', "published")->first()->{static::$itemNamePlural}()->first()->slug;
    $call = $this->callAjax("get", static::$url . "/" . $slug);
    $call->assertStatus(200);
    $content = \json_decode($call->getContent());

    $entityContentValidator = v
      ::attribute('meta', v::{static::$itemName}(true))
      ->attribute('posts', v::arrayVal()->each(v::post()));
    v::assert($entityContentValidator, $content);
  }

  public function testGetSort()
  {
    $this->assertEquals($this->call("GET", static::$url . "/")->getContent(), $this->call("GET", static::$url . "/?sort=popularity")->getContent());
    $this->assertEquals(
      json_decode($this->call("GET", static::$url . "/")->getContent()),
      array_reverse(
        json_decode($this->call("GET", static::$url . "/?sort=popularity.asc")->getContent())
      )
    );
    $this->assertEquals(
      json_decode($this->call("GET", static::$url . "/?sort=name")->getContent()),
      array_reverse(
        json_decode($this->call("GET", static::$url . "/?sort=name.desc")->getContent())
      )
    );
  }

  public function testUpdate()
  {
    $category = call_user_func([static::$model, "first"]);
    $id       = $category->id;
    $slug     = $category->slug;
    $call     = $this->callAjax("put", static::$url . "/{$slug}", [
      "name" => "Oldest Life",
    ]);
    $call->assertStatus(401);
  }

  public function testUpdateLoggedIn()
  {
    $this->login();
    $category = call_user_func([static::$model, "first"]);
    $id       = $category->id;
    $slug     = $category->slug;
    $newData  = [
      "name"  => "Oldest Life",
      "title" => "Ye Olde Life",
    ];
    $call = $this->callAjax("put", static::$url . "/{$slug}", $newData);
    $call->assertStatus(200);

    $updatedCategory = call_user_func([static::$model, "find"], $id);
    $this->assertEquals($newData["name"], $updatedCategory->name, "name not equal");
    $this->assertEquals("oldest-life", $updatedCategory->slug, "slug not equal");
    $this->assertEquals($newData["title"], $updatedCategory->title, "slug not equal");
  }

  public function testDestroyForbidden()
  {
    $category = call_user_func([static::$model, "first"]);
    $id       = $category->id;
    $slug     = $category->slug;
    $call     = $this->callAjax("delete", static::$url . "/{$slug}");
    $call->assertStatus(401);
  }

  public function testDestroyOk()
  {
    $category = call_user_func([static::$model, "first"]);
    $id       = $category->id;
    $slug     = $category->slug;

    $this->login();
    $call = $this->callAjax("delete", static::$url . "/{$slug}");
    $call->assertStatus(204);
  }

  public function testDestroyWhichNotExists()
  {
    $this->login();
    $call = $this->callAjax("delete", static::$url . "/definetily-not-exists");
    $call->assertStatus(400);
  }

  public function testDestroySomethingWrong()
  {
    $this->login();
    $call = $this->callAjax("delete", static::$url . "/wrong@item");
    $call->assertStatus(404);
  }
}
