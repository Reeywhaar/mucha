<?php

namespace Mucha\Tests\Unit\Models;

use Illuminate\Support\Facades\Config;
use Mucha\Lib\Path;
use Mucha\Models\File;
use Mucha\Models\Thumb;
use Mucha\Tests\TestCase;

class ThumbTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  protected $thumbsPath;

  protected function setUp(): void
  {
    parent::setUp();
    $this->thumbsPath = Path::resolve(Config::get("app.thumbs_directory"));
    if (file_exists($this->thumbsPath)) {
      File::removeDirectory($this->thumbsPath);
    }
  }

  public function testCreatesDirectory()
  {
    Thumb::init();
    $this->assertTrue(file_exists($this->thumbsPath), "Directory not created");
  }

  public function testScalesImage()
  {
    Thumb::init();
    $t = Thumb::get("/pics/test_image.png", 200, 200);
    $this->assertTrue(file_exists($t['path']));
  }
}
