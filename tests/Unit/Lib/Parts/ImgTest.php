<?php

namespace Mucha\Tests\Unit\Lib\Parts;

use Mucha\Lib\Parts\Img;
use Mucha\Tests\TestCase;

class ImgTest extends TestCase
{
  public function testNotExistent()
  {
    $p = new Img('/pics/notexistent.jpg');
    $this->assertEquals($p->title, '');
    $this->assertEquals($p->width, null);
    $this->assertEquals($p->height, null);
  }
  public function testExistent()
  {
    $p = new Img('/pics/test_image.png', 'The Gift');
    $this->assertEquals($p->title, 'The Gift');
    $this->assertEquals($p->width, 1090);
    $this->assertEquals($p->height, 1030);
  }
  public function testRemote()
  {
    $p = new Img('https://upload.wikimedia.org/wikipedia/commons/2/2b/Alfons_Mucha_-_1896_-_Winter.jpg', 'Alphonse Mucha');
    $this->assertEquals($p->title, 'Alphonse Mucha');
    $this->assertEquals($p->width, 508);
    $this->assertEquals($p->height, 1000);
  }
}
