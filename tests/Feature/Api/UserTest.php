<?php

namespace Mucha\Tests\Feature\Api;

use Mucha\Lib\Auth;
use Mucha\Models\User;
use Mucha\Tests\TestCase;
use Mucha\Tests\Validator as v;
use PHPUnit\Framework\Assert;

class UserTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testGet()
  {
    $response = $this->callAjax('GET', '/api/users/');
    $response->assertStatus(401);
  }

  public function testGetLoggedIn()
  {
    $this->login();
    $response = $this->callAjax('GET', '/api/users/');
    $response->assertStatus(200);
    $body = json_decode($response->getContent());
    v::assert(v::user(true), $body);
  }

  public function testDelete()
  {
    $response = $this->callAjax('delete', '/api/users/1');
    $response->assertStatus(401);
  }

  public function testDeleteLoggedIn()
  {
    $this->login();
    $response = $this->callAjax('delete', "/api/users/{$this->user->id}");
    $response->assertStatus(204);
    $user = User::whereId($this->user->id)->first();
    $this->assertTrue($user === null);
  }

  public function testUpdate()
  {
    $response = $this->callAjax('put', '/api/users');
    $response->assertStatus(401);
  }

  public function testUpdateLoggedInWithEmptyData()
  {
    $this->login();
    $response = $this->callAjax('put', '/api/users');
    $response->assertStatus(400);
  }

  public function testUpdateLoggedInWithWrongUid()
  {
    $this->login();
    $response = $this->callAjax('put', '/api/users', [
      "id"    => "100000",
      "uid"   => "23232",
      'name'  => 'nonexistinguser',
      'email' => 'stru@gui.com',
    ]);
    $response->assertStatus(400);
  }

  public function testUpdateLoggedIn()
  {
    $this->login();
    $user     = User::first();
    $response = $this->callAjax('put', '/api/users', [
      "id"    => $user->id,
      "uid"   => $user->uid,
      'name'  => "ruster",
      'email' => 'stru@gui.com',
    ]);
    $response->assertStatus(204);
  }

  public function testUpdateLoggedInWithExistantUserName()
  {
    $this->login();
    $user     = User::first();
    $response = $this->callAjax('put', '/api/users', [
      "id"       => $user->id,
      "uid"      => $user->uid,
      'name'     => Auth::user()->name,
      'email'    => 'stru@gui.com',
      'password' => 'sterzhen',
    ]);
    $response->assertStatus(204);
  }

  public function testPosts()
  {
    $this->login();
    $response = $this->callAjax("get", "/api/users/posts");
    $response->assertStatus(200);
    $content = \json_decode($response->getContent());
    v::assert(v::arrayVal()->each(v::post()), $content);
  }

  public function testCategories()
  {
    $this->login();
    $response = $this->callAjax("get", "/api/users/categories");
    $response->assertStatus(200);
    $content = \json_decode($response->getContent());
    v::assert(v::arrayVal()->each(v::stringType()->notEmpty()), $content);
  }

  public function testTags()
  {
    $this->login();
    $response = $this->callAjax("get", "/api/users/tags");
    $response->assertStatus(200);
    $content = \json_decode($response->getContent());
    v::assert(v::arrayVal()->each(v::stringType()->notEmpty()), $content);
  }

  public function testListApiKey()
  {
    $this->login();
    $response = $this->callAjax("get", "/api/users/api_keys");
    $response->assertStatus(200);
    $content = \json_decode($response->getContent());
    v::assert(v::arrayVal()->notEmpty()->each(v::apiKey()->notEmpty()), $content);
  }

  public function testGetApiKey()
  {
    $this->login();
    $id       = Auth::user()->api_keys->first()->id;
    $response = $this->callAjax("get", "/api/users/api_keys/" . $id);
    $response->assertStatus(200);
    $content = \json_decode($response->getContent());
    v::assert(v::apiKey()->notEmpty(), $content);
  }

  public function testCreateApiKey()
  {
    $this->login();
    $response = $this->callAjax("post", "/api/users/api_keys", [
      "description" => "trololo",
    ]);
    $response->assertStatus(201);
  }

  public function testUpdateApiKey()
  {
    $this->login();
    $user = Auth::user();
    $user->createApiKey("jest");
    $id       = $user->api_keys()->where("description", "jest")->first()->id;
    $response = $this->callAjax("put", "/api/users/api_keys/" . $id, [
      "description" => "trololo",
    ]);
    $response->assertStatus(204);
  }

  public function testRegenerateApiKey()
  {
    $this->login();
    $originalKey = Auth::user()->api_keys->first();
    $id          = $originalKey->id;
    $response    = $this->callAjax("put", "/api/users/api_keys/" . $id . "/regenerate");
    $key         = Auth::user()->api_keys->first(function ($key) use ($id) {
      return $key->id === $id;
    });
    Assert::assertNotEquals($originalKey->key, $key->key);
    $response->assertStatus(200);
  }

  public function testRevokeApiKey()
  {
    $this->login();
    $user = Auth::user();
    $user->createApiKey("jest");
    $id       = $user->api_keys()->where("description", "jest")->first()->id;
    $response = $this->callAjax("delete", "/api/users/api_keys/" . $id);
    $response->assertStatus(204);
  }
}
