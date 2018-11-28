<?php
namespace Mucha\Tests\Unit\Lib;

use Mucha\Lib\Tools;
use Mucha\Tests\TestCase;

class ToolsTest extends TestCase
{
  public function testSluggify()
  {
    $f = function ($str) {
      return Tools::slugify($str);
    };
    $this->assertEquals('mens-health-magazine', $f("Men's Health Magazine"));
    $this->assertEquals('medium:cg', $f("Medium:CG"));
    $this->assertEquals('creative', $f("crea!@#$%^&*()tive"));
    $this->assertEquals('bang-bang-studio', $f("Bang! Bang! Studio"));
  }
}
