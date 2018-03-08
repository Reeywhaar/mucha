# apidoc.php
<?php

require 'vendor/autoload.php';

use Crada\Apidoc\Builder;
use Crada\Apidoc\Exception;

$classes = array(
  '\App\Http\Controllers\Api\UsersController',
  '\App\Http\Controllers\Api\PostsController',
  '\App\Http\Controllers\Api\CategoriesController',
  '\App\Http\Controllers\Api\TagsController',
  '\App\Http\Controllers\Api\FileController',
);

$output_dir = __DIR__ . '/public/apidocs';
$output_file = 'index.html'; // defaults to index.html

try {
  $builder = new Builder($classes, $output_dir, 'Mucha Api', $output_file);
  $builder->generate();
} catch (Exception $e) {
  echo 'There was an error generating the documentation: ', $e->getMessage();
}
