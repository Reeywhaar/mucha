<?php
namespace Mucha\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
  /**
   * This namespace is applied to your controller routes.
   */
  protected $namespace = 'Mucha\Http\Controllers';

  public function boot()
  {
    parent::boot();
  }

  /**
   * Maps internal, api, and web router
   */
  public function map()
  {
    Route::pattern('id', '[0-9]+');
    Route::pattern('page', '[0-9]+');
    Route::pattern('slug', '(\w|[0-9]|-|_|:)+');
    Route::pattern('slugs', '(\w|[0-9]|-|_|:)+(&{1}(\w|[0-9]|-|_|:)+)+');
    Route::pattern('note', '(\w|[0-9]|-|_|:)+');
    Route::pattern('category', '(\w|[0-9]|-|_|:)+');

    Route::group([
      'namespace' => $this->namespace,
    ], function ($router) {
      require base_path('routes/internal.php');
    });
    $this->mapApiRoutes();
    $this->mapWebRoutes();
  }

  protected function mapWebRoutes()
  {
    Route::group([
      'middleware' => 'web',
      'namespace'  => $this->namespace,
    ], function ($router) {
      require base_path('routes/web.php');
    });
  }

  protected function mapApiRoutes()
  {
    Route::group([
      'middleware' => 'api',
      'namespace'  => $this->namespace . "\Api",
      'prefix'     => 'api',
    ], function ($router) {
      require base_path('routes/api.php');
    });
  }
}
