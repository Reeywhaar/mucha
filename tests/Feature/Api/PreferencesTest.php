<?php
namespace Mucha\Tests\Feature\Api;

use Mucha\Http\Controllers\Api\PreferencesController as Pr;
use Mucha\Tests\TestCase;

class PreferencesTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testGet()
  {
    $this->login();
    $resp = $this->callAjax('get', '/api/preferences');
    $resp->assertStatus(200);
  }

  public function testSave()
  {
    $this->login();
    Pr::_put([
      'key'   => 'directories.pictures',
      'value' => '/pics',
    ]);

    $prefs = Pr::_get();
    $this->assertArrayHasKey('directories', $prefs, 'st1');
    $this->assertArrayHasKey('pictures', $prefs['directories'], 'st1');

    Pr::_put([
      'key'   => 'directories.sever',
      'value' => 'server',
    ]);

    $prefs = Pr::_get();
    $this->assertArrayHasKey('directories', $prefs, 'st2');
    $this->assertArrayHasKey('pictures', $prefs['directories'], 'st2');
    $this->assertArrayHasKey('sever', $prefs['directories'], 'st2');

    Pr::_put([
      'key'   => 'directories.sever.right',
      'value' => 'nope',
    ]);
    $prefs = Pr::_get();
    $this->assertArrayHasKey('directories', $prefs, 'st3');
    $this->assertArrayHasKey('pictures', $prefs['directories'], 'st3');
    $this->assertArrayHasKey('sever', $prefs['directories'], 'st3');
    $this->assertArrayHasKey('right', $prefs['directories']['sever'], 'st3');
  }
}
