<?php
namespace Mucha\Tests\Unit\Models;

use Mucha\Models\ApiKey;
use Mucha\Models\User;
use Mucha\Tests\SeedDatabase;
use Mucha\Tests\TestCase;
use Mucha\Tests\Validator as v;

class ApiKeyTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testCreate()
  {
    $user = User::first();
    $key  = ApiKey::create($user->uid, "testkey");
    $this->assertInstanceOf(ApiKey::class, $key);
    v::assertModel(v::apiKey(), $key);
  }

  /**
   * @expectedException        Exception
   * @expectedExceptionMessage Key already exists
   */
  public function testCreateExists()
  {
    $user = User::first();
    ApiKey::create($user->uid, "testdesc");
    ApiKey::create($user->uid, "testdesc");
  }

  public function testRegenerate()
  {
    $user = User::first();
    $key  = ApiKey::create($user->uid, "testkey");
    $key->regenerate();
    $this->assertInstanceOf(ApiKey::class, $key);
    v::assertModel(v::apiKey(), $key);
  }

  public function testSetDescription()
  {
    $user = User::first();
    $key  = ApiKey::create($user->uid, "testdesc");
    $key->setDescription("changedDesc");

    $sKey = $user->api_keys->where("description", "changedDesc")->first();
    $this->assertInstanceOf(ApiKey::class, $sKey);
    v::assertModel(v::apiKey(), $sKey);
  }

  /**
   * @expectedException        Exception
   * @expectedExceptionMessage Description already exists
   */
  public function testSetDescriptionExists()
  {
    $user = User::first();
    ApiKey::create($user->uid, "testdesc");
    $b = ApiKey::create($user->uid, "dijon");
    $b->setDescription("testdesc");
  }
}
