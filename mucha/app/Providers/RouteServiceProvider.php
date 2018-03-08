<?php
namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
  /**
   * This namespace is applied to your controller routes.
   *
   * In addition, it is set as the URL generator's root namespace.
   *
   * @var string
   */
  protected $namespace = 'App\Http\Controllers';

  /**
   * Define your route model bindings, pattern filters, etc.
   *
   * @return void
   */
  public function boot()
  {
    parent::boot();
  }

  /**
   * Define the routes for the application.
   *
   * @return void
   */
  public function map()
  {
    Route::pattern('id', '[0-9]+');
    Route::pattern('page', '[0-9]+');
    Route::pattern('slug', '(\w|[0-9]|-|_|:)+');
    Route::pattern('slugs', '(\w|[0-9]|-|_|:)+(&{1}(\w|[0-9]|-|_|:)+)+');
    Route::pattern('note', '(\w|[0-9]|-|_|:)+');
    Route::pattern('category', '(\w|[0-9]|-|_|:)+');

    $this->mapApiRoutes();
    $this->mapWebRoutes();
  }

  /**
   * Define the "web" routes for the application.
   *
   * These routes all receive session state, CSRF protection, etc.
   *
   * @return void
   */
  protected function mapWebRoutes()
  {
    Route::group([
      'middleware' => 'web',
      'namespace' => $this->namespace,
    ], function ($router) {
      require base_path('routes/web.php');
    });
  }

  /**
   * Define the "api" routes for the application.
   *
   * These routes are typically stateless.
   *
   * @return void
   */
  protected function mapApiRoutes()
  {
    Route::group([
      'middleware' => 'api',
      'namespace' => $this->namespace . "\Api",
      'prefix' => 'api',
    ], function ($router) {
      require base_path('routes/api.php');
    });
  }
}
