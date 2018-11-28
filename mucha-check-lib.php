<?php
class Check
{
  public static function shell(string $cmd, bool $silent = true)
  {
    if ($silent) {
      shell_exec($cmd);
    } else {
      echo preg_replace("/^/mi", "  • ", shell_exec($cmd));
    }
  }
}
