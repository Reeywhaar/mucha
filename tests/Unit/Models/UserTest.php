<?php

namespace Mucha\Tests\Unit\Models;

use Mucha\Models\ApiKey;
use Mucha\Models\User;
use Mucha\Tests\TestCase;
use Mucha\Tests\Validator as v;

class UserTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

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
