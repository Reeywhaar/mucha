<?php

namespace Mucha\Lib;

class LockFile
{
  private $path;


  public function __construct($path)
  {
    $this->path = $path;
  }

  public function check()
  {
    return file_exists($this->path);
  }

  public function lock()
  {
    if ($this->check()) {
      throw new \Exception("File {$this->path} is locked");
    }
    if (!file_put_contents($this->path, "1")) {
      throw new \Exception("Cannot lock file {$this->path}");
    }
  }

  public function unlock()
  {
    if (!unlink($this->path)) {
      throw new \Exception("Cannot unlock file {$this->path}");
    }
  }
}
