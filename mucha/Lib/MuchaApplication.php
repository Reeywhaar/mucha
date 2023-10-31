<?php

namespace Mucha\Lib;

use Illuminate\Foundation\Application;

class MuchaApplication extends Application
{
  public function configPath($path = '')
  {
    if (env('APP_ENV') === "testing" || php_sapi_name() === "cli") {
      return Path::resolve("./assets/config", $path);
    }
    return Path::resolve("./config", $path);
  }

  public function publicPath($path = '')
  {
    return Path::resolve("./static", $path);
  }

  public function storagePath($path = '')
  {
    return Path::resolve("./storage", $path);
  }

  public function muchaPath()
  {
    return $this->basePath;
  }

  public function environmentPath()
  {
    return getcwd();
  }

  public function getCachedServicesPath()
  {
    return Path::resolve("./storage/bootstrap_cache/services.php");
  }

  public function getCachedPackagesPath()
  {
    return Path::resolve("./storage/bootstrap_cache/packages.php");
  }
}
