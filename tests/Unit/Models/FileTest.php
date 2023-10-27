<?php

namespace Mucha\Tests\Unit\Models;

use Mucha\Models\File;
use Mucha\Tests\TestCase;

class FileTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testResolve()
  {
    $cases = [
      ["/", ["/"]],
      ["/test/kult", ["/test", "kult", "./"]],
      ["/var/run/redis.sock", ["/var", "run", "redis.sock"]],
      ["/var/redis.sock", ["/var", "run", "../", "redis.sock"]],
      [base_path(), ["./"]],
      [dirname(base_path()), ["../"]],
    ];
    foreach ($cases as $case) {
      $this->assertEquals(
        $case[0],
        call_user_func_array([File::class, "resolve"], $case[1])
      );
    }
  }

  public function testAbs()
  {
    $cases = [
      [base_path(), ["/"]],
      [base_path() . "/test/kult", ["/test", "kult", "./"]],
    ];
    foreach ($cases as $case) {
      $this->assertEquals(
        $case[0],
        call_user_func_array([File::class, "abs"], $case[1])
      );
    }
  }

  public function testNew()
  {
    $file = new File("./");
    $this->assertEquals("dir", $file->getType());
    $this->assertEquals("mucha", $file->getName());

    $file = new File("./test");
    $this->assertEquals("nonexistent", $file->getType());
    $this->assertEquals("test", $file->getName());
  }

  public function testPropChange()
  {
    $file = new File("/tmp/redis.sock");
    $this->assertEquals("/tmp/redis.sock", $file->getPath());
    $file->setExtension("txt");
    $this->assertEquals("/tmp/redis.txt", $file->getPath());
    $file->setFilename("mysql.sock");
    $this->assertEquals("/tmp/mysql.sock.txt", $file->getPath());
    $file->setName("Grid.jpg");
    $this->assertEquals("/tmp/Grid.jpg", $file->getPath());
    $file->setDir("/var/run//", "test");
    $this->assertEquals("/var/run/test/Grid.jpg", $file->getPath());
  }

  public function testLs()
  {
    $file = File::ls('./');
    $this->assertTrue(is_array($file->toArray()));
  }

  public function testTree()
  {
    $file = File::tree("../static/pics");
    $this->assertTrue(is_array($file->toArray()));
  }
}
