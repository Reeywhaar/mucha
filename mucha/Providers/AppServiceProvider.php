<?php

namespace Mucha\Providers;

use Illuminate\Support\ServiceProvider;
use Mucha\Models\Thumb;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    Thumb::init();
  }

  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    $this->app->bind('path.config', function () {
      return realpath(getcwd() . "/config");
    });
    $this->app->bind('path.public', function () {
      return realpath(getcwd() . "/static");
    });
  }
}
