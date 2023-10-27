<?php

namespace Mucha\TestsUnit\Lib\Parts;

use Mucha\Lib\Parts\Text;
use Mucha\Tests\TestCase;

class TextTest extends TestCase
{
  public function testBasic()
  {
    $t = new Text('test');
    $this->assertEquals('test', (string) $t);
  }
  public function testOutput()
  {
    $t = new Text('{{domain}}/test');
    $this->assertEquals('http://mucha.test/test', (string) $t);
    $this->assertEquals('{{domain}}/test', $t->raw());
  }
  public function testJSON()
  {
    $t = new Text('test{{domain}}');
    $this->assertEquals(
      '{"type":"text","text":"test{{domain}}","formatted":"testhttp:\/\/mucha.test","custom":[]}',
      json_encode($t)
    );
  }
}
