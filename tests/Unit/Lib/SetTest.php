<?php
namespace Mucha\Tests\Unit\Lib;

use Mucha\Lib\Set;
use Mucha\Tests\TestCase;

class SetTest extends TestCase
{
  public function testConstruct()
  {
    $set = new Set([
      [
        "key"   => "testkey",
        "value" => "testvalue",
      ],
    ]);
    $this->assertEquals(get_class($set), Set::class);
  }
  public function testHas()
  {
    $set = new Set([
      [
        "key"   => "testkey",
        "value" => "testvalue",
      ],
    ]);
    $this->assertTrue($set->has("testkey"));
    $this->assertFalse($set->has("testdkey"));
  }
  public function testGet()
  {
    $set = new Set([
      [
        "key"   => "testkey",
        "value" => "testvalue",
      ],
    ]);
    $this->assertEquals($set->get("testkey"), "testvalue");
  }
  public function testSet()
  {
    $set = new Set();
    $set->set("tratata", "exists");
    $this->assertEquals($set->get("tratata"), "exists");
  }
  public function testUnset()
  {
    $set = new Set([
      [
        "key"   => "testkey",
        "value" => "testvalue",
      ],
    ]);
    $set->unset("testkey");
    $this->assertFalse($set->has("testkey"));
  }
  public function testJSONSerialize()
  {
    $set = new Set([
      [
        "key"   => "testkey",
        "value" => "testvalue",
      ],
    ]);
    $this->assertEquals(json_encode($set), '[{"key":"testkey","value":"testvalue"}]');
  }
}
