<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    //

  }

  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    $this->app->bind('path.config', function () {
      return realpath(base_path("../config"));
    });
    $this->app->bind('path.public', function () {
      return realpath(base_path("../static"));
    });
  }
}
