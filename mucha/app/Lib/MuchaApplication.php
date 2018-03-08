<?php
namespace App\Lib;

use Illuminate\Foundation\Application;

class MuchaApplication extends Application
{
  public function configPath($path = '')
  {
    return realpath($this->basePath . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '/config' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
  }

  public function publicPath($path = '')
  {
    return realpath($this->basePath . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '/static' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
  }

  public function environmentPath()
  {
    return dirname(realpath($this->basePath));
  }
}
