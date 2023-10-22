<?php

namespace Mucha\Lib;

use Illuminate\Foundation\Application;

class MuchaApplication extends Application
{
  public function configPath($path = '')
  {
    return realpath(getcwd() . DIRECTORY_SEPARATOR . 'config' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
  }

  public function publicPath($path = '')
  {
    return realpath(getcwd() . DIRECTORY_SEPARATOR . 'static' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
  }

  public function storagePath($path = '')
  {
    return $this->joinPaths(getcwd() . DIRECTORY_SEPARATOR . 'storage', $path);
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
    return $this->joinPaths(getcwd(), 'storage/bootstrap_cache/services.php');
  }

  public function getCachedPackagesPath()
  {
    return $this->joinPaths(getcwd(), 'storage/bootstrap_cache/packages.php');
  }
}
