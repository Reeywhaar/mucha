<?php

namespace Mucha\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
  /**
   * The application's global HTTP middleware stack.
   *
   * These middleware are run during every request to your application.
   *
   * @var array
   */
  protected $middleware = [
    \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
  ];

  /**
   * The application's route middleware groups.
   */
  protected $middlewareGroups = [
    'web'         => [
      'encrypt-cookies',
      'add-cookies',
      'session',
      'share-errors',
      'csrf',
      'bindings',
    ],

    'api'         => [
      'bindings',
      'throttle:120,1',
      'wrap-errors',
    ],

    'private-api' => [
      "api",
      "api-auth",
    ],
  ];

  /**
   * The application's route middleware.
   */
  protected $routeMiddleware = [
    'add-cookies'     => \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    'session'         => \Illuminate\Session\Middleware\StartSession::class,
    'share-errors'    => \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    'auth.basic'      => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
    'bindings'        => \Illuminate\Routing\Middleware\SubstituteBindings::class,
    'can'             => \Illuminate\Auth\Middleware\Authorize::class,
    'throttle'        => \Illuminate\Routing\Middleware\ThrottleRequests::class,
    'encrypt-cookies' => \Mucha\Http\Middleware\EncryptCookies::class,
    'csrf'            => \Mucha\Http\Middleware\VerifyCsrfToken::class,
    'auth'            => \Mucha\Http\Middleware\Authenticate::class,
    'api-auth'        => \Mucha\Http\Middleware\ApiAuthorize::class,
    'wrap-errors'     => \Mucha\Http\Middleware\WrapErrorToJSON::class,
    'force-ssl'       => \Mucha\Http\Middleware\ForceSSL::class,
  ];
}
