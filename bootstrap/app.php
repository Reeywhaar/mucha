<?php

\Mucha\Lib\Preflight::ensure_storage();

$app = new \Mucha\Lib\MuchaApplication(dirname(__DIR__));

$app->singleton(
  Illuminate\Contracts\Http\Kernel::class,
  \Mucha\Http\Kernel::class
);

$app->singleton(
  Illuminate\Contracts\Console\Kernel::class,
  \Mucha\Console\Kernel::class
);

$app->singleton(
  Illuminate\Contracts\Debug\ExceptionHandler::class,
  \Mucha\Exceptions\Handler::class
);

return $app;
