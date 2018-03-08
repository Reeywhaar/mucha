<?php
namespace Tests\Unit\Models;

use App\Models\ApiKey;
use App\Models\User;
use Tests\TestCase;
use Tests\Validator as v;

class UserTest extends TestCase
{
  use \Tests\SeedDatabase;

  public function testUser()
  {
    $user = User::first();
    $this->assertInstanceOf(User::class, $user);
    v::assertModel(v::user(), $user);
  }

  public function testCreateApiKey()
  {
    $user = User::first();
    $user->createApiKey("test");
    $key = $user->api_keys->where("description", "test")->first();
    $this->assertInstanceOf(ApiKey::class, $key);
    $this->assertEquals($key->user_uid, $user->uid);
  }
}
