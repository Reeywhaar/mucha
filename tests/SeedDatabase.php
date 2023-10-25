<?php

namespace Mucha\Tests;

use Illuminate\Support\Facades\Artisan;

trait SeedDatabase
{
  public function runDatabaseSeeding()
  {
    Artisan::call('migrate:fresh');
    Artisan::call('db:seed', ['--class' => 'TestSeeder']);

    $this->beforeApplicationDestroyed(function () {
      Artisan::call('migrate:reset');
    });
  }
}
