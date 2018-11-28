<?php
namespace Mucha\Tests\Unit\Lib;

use Mucha\Lib\Generator;
use Mucha\Tests\TestCase;

class GeneratorTest extends TestCase
{
  public function testBasic()
  {
    $arr = [1, 2, 3];
    $g   = new Generator($arr);
    $this->assertInstanceOf(Generator::class, $g);
  }

  public function testIteration()
  {
    $g   = new Generator([1, 2, 3]);
    $sum = 0;
    foreach ($g as $item) {
      $sum += $item;
    }
    $this->assertEquals(6, $sum);
  }

  public function testToArray()
  {
    $arr = [1, 2, 3];
    $g   = new Generator($arr);
    $this->assertEquals([1, 2, 3], $g->toArray());
  }

  public function testMap()
  {
    $arr = [1, 2, 3];
    $g   = new Generator($arr);
    $this->assertEquals([2, 4, 6], $g->map(function ($x) {
      return $x * 2;
    })->toArray());
  }

  public function testFilter()
  {
    $arr = [1, 2, 3];
    $g   = new Generator($arr);
    $this->assertEquals([2], $g->filter(function ($x) {
      return $x % 2 === 0;
    })->toArray());
  }

  public function testReduce()
  {
    $arr = [1, 2, 3];
    $g   = new Generator($arr);
    $this->assertEquals(6, $g->reduce(function ($c, $x) {
      return $c + $x;
    }));

    $arr = [1, 2, 3];
    $g   = new Generator($arr);
    $this->assertEquals(12, $g->reduce(function ($c, $x) {
      return $c + $x;
    }, 6));
  }

  public function testTake()
  {
    $arr = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $g   = new Generator($arr);
    $this->assertEquals([1, 2, 3, 4, 5], $g->take(5)->toArray());
  }

  public function testSkip()
  {
    $arr = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $g   = new Generator($arr);
    $this->assertEquals([6, 7, 8, 9, 10], $g->skip(5)->toArray());
  }

  public function testPrepend()
  {
    $arr = [1, 2, 3, 4, 5];
    $g   = new Generator($arr);
    $this->assertEquals(["a", "b", "c", 1, 2, 3, 4, 5], $g->prepend(["a", "b", "c"])->toArray());
  }

  public function testAppend()
  {
    $arr = [1, 2, 3, 4, 5];
    $g   = new Generator($arr);
    $this->assertEquals([1, 2, 3, 4, 5, "a", "b", "c"], $g->append(["a", "b", "c"])->toArray());
  }
}
