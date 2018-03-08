<?php
namespace Tests\Feature\Api;

use Tests\TestCase;
use Tests\Validator as v;
use \App\Http\Controllers\Api\FileController;

class FileTest extends TestCase
{
  use \Tests\SeedDatabase;

  public function testAbs()
  {
    $f = \Closure::fromCallable([FileController::class, 'abs']);
    $base = dirname(base_path()) . \Config::get("app.static_path");
    $this->assertEquals($base . '/builder.jpg', $f('builder.jpg'));
    $this->assertEquals($base . '/builder.jpg', $f('/builder.jpg'));
    $this->assertEquals($base . '/path/builder.jpg', $f('path', 'builder.jpg'));
    $this->assertEquals($base . '/path/builder.jpg', $f('/path', '/builder.jpg'));
  }

  public function testSafeName()
  {
    $f = \Closure::fromCallable([FileController::class, 'generateSafeName']);
    $this->assertEquals('builder.jpg', $f('Builder.jpg'));
    $this->assertEquals('builder-woman.jpg', $f('Builder Woman.jpg'));
    $this->assertEquals('builder-woman.jpg', $f('Builder Wo\'man.jpg'));
    $this->assertEquals('builder-woman-no-one.jpg', $f('Builder Wo\'man No One.jpg'));
    $this->assertEquals('builderwoman-no-one.jpg', $f('Builder@Wo\'man No One.jpg'));
    $this->assertEquals('testtest', $f('test!"\'$#%^&*()test'));
    $this->assertEquals('test1234test', $f('test1234test'));
    $this->assertEquals('nospace', $f('   nospace'));
    $this->assertEquals('nospace', $f('nospace   '));
  }

  public function testDirectory()
  {
    $this->login();
    $call = $this->callAjax("get", "/api/directory/tree?dir=%2F");
    $content = \json_decode($call->getContent());
    $call->assertStatus(200);
    v::assert(v::directoryTree(), $content);
  }

  public function testDirectoryListing()
  {
    $this->login();
    $call = $this->callAjax("get", "/api/directory?dir=%2F");
    $content = \json_decode($call->getContent());
    $call->assertStatus(200);
    v::assert(v::arrayVal()->each(v::file())->sorted(function ($file) {
      return $file->modified;
    }, false), $content);
  }
}
