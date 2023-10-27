<?php

namespace Mucha\Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
  public function createApplication()
  {
    $app = require __DIR__ . '/../bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();

    $uses = array_flip(class_uses_recursive(static::class));
    if (isset($uses[SeedDatabase::class])) {
      $this->runDatabaseSeeding();
    }
    return $app;
  }
}
