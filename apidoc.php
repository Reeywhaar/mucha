<?php

require __DIR__ . '/bootstrap/autoload.php';

use Crada\Apidoc\Builder;
use Crada\Apidoc\Exception;

$dotenv = Dotenv\Dotenv::createUnsafeImmutable(__DIR__ . DIRECTORY_SEPARATOR . "assets");
$dotenv->load();

$app = require_once __DIR__ . '/bootstrap/app.php';

/**
 * @var \Mucha\Http\Kernel $kernel
 */
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();


$classes = array(
  \Mucha\Http\Controllers\Api\UsersController::class,
  \Mucha\Http\Controllers\Api\PostsController::class,
  \Mucha\Http\Controllers\Api\CategoriesController::class,
  \Mucha\Http\Controllers\Api\TagsController::class,
  \Mucha\Http\Controllers\Api\FileController::class,
);

$output_dir  = __DIR__ . '/apidocs';
$output_file = 'index.html'; // defaults to index.html

try {
  $builder = new Builder($classes, $output_dir, 'Mucha Api', $output_file);
  $builder->generate();
} catch (Exception $e) {
  echo 'There was an error generating the documentation: ', $e->getMessage();
}
