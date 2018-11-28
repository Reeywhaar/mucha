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

  public function muchaPath()
  {
    return $this->basePath;
  }

  public function environmentPath()
  {
    return getcwd();
  }
}
