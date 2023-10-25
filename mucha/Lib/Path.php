<?php

namespace Mucha\Lib;

use Eloquent\Pathogen\Path as PathogenPath;
use Eloquent\Pathogen\Resolver\BasePathResolver;

class Path
{
  public static function resolve(...$paths): string
  {
    $basePath = PathogenPath::fromString(getcwd());
    $joined = PathogenPath::fromString(self::join(...$paths));
    $resolver = new BasePathResolver;
    return $resolver->resolve($basePath, $joined)->normalize()->string();
  }

  public static function join(...$paths): string
  {
    if (count($paths) === 0) {
      return "";
    }
    if (count($paths) === 1) {
      return $paths[0];
    }

    $p = PathogenPath::fromString($paths[0]);

    for ($i = 1; $i < count($paths); $i++) {
      $p = $p->join(PathogenPath::fromString($paths[$i]));
    }

    return $p->normalize()->string();
  }
}
