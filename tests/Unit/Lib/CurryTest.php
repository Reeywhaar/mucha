<?php
namespace Mucha\Tests\Unit\Lib;

use Mucha\Lib\Curry;
use Mucha\Tests\TestCase;

class Mock
{
  public static function mul($a, $b)
  {
    return $a * $b;
  }
};

class CurryTest extends TestCase
{
  public function testBasic()
  {
    $add = function ($a, $b) {
      return $a + $b;
    };
    $add2 = Curry::make($add, 2);
    $this->assertEquals(6, $add2(4));
  }
  public function testGlobalFunction()
  {
    $c = Curry::make('count', [1, 2, 3, 4]);
    $this->assertEquals(4, $c);
  }
  public function testClassMethod()
  {
    $mul = Curry::make([Mock::class, "mul"], 3);
    $this->assertEquals(12, $mul(4));
  }
  public function testPass()
  {
    $slice3 = Curry::make('substr', Curry::$pass, 0, 3);
    $this->assertEquals('hel', $slice3("helloworld"));
  }
  public function testMultiplePass()
  {
    $greet = function ($name, $lastname, $says = "hello", $greet = "hello", $ending = "!") {
      return "$name $lastname $says $greet$ending";
    };
    $gr = Curry::make($greet, Curry::$pass, "Malkovich", Curry::$pass, "gtfo");
    $this->assertEquals('John Malkovich shouts gtfo!', $gr("John", "shouts"));
  }
  public function testMultipleBoundPass()
  {
    $greet = function ($name, $lastname, $says = "hello", $greet = "hello", $ending = "!") {
      return "$name $lastname $says $greet$ending";
    };
    $gr     = Curry::make($greet, Curry::$pass, "Malkovich", Curry::$pass, "gtfo");
    $grIvan = Curry::make($gr, "Ivan");
    $this->assertEquals('Ivan Malkovich shouts gtfo!', $grIvan("shouts"));
  }
}
