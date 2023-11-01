<?php

use Illuminate\Support\Facades\Route;
use Mucha\Http\Controllers\Api\ApiController;
use Mucha\Http\Controllers\Api\CategoriesController;
use Mucha\Http\Controllers\Api\FileController;
use Mucha\Http\Controllers\Api\PostsController;
use Mucha\Http\Controllers\Api\PreferencesController;
use Mucha\Http\Controllers\Api\TagsController;
use Mucha\Http\Controllers\Api\UsersController;

Route::get('/config', [ApiController::class, 'config'])->middleware("private-api");
Route::get('/preferences', [PreferencesController::class, 'get'])->middleware("private-api");
Route::put('/preferences', [PreferencesController::class, 'put'])->middleware("private-api");

Route::post('/users/login', [UsersController::class, 'login'])->middleware(['api', 'encrypt-cookies', 'add-cookies', 'session']);
Route::post('/users/logout', [UsersController::class, 'logout'])->middleware("private-api");
Route::get('/users/posts', [UsersController::class, 'userPosts'])->middleware("private-api");
Route::get('/users/categories', [UsersController::class, 'userCategories'])->middleware("private-api");
Route::get('/users/tags', [UsersController::class, 'userTags'])->middleware("private-api");
Route::get('/users', [UsersController::class, 'get'])->middleware("private-api");
Route::post('/users', [UsersController::class, 'store'])->middleware("private-api");
Route::put('/users', [UsersController::class, 'update'])->middleware("private-api");
Route::post('/users/reset_request', [UsersController::class, 'reset_request'])->middleware("private-api");
Route::post('/users/password_restore', [UsersController::class, 'password_restore'])->middleware("private-api");
Route::delete('/users/{id}', [UsersController::class, 'destroy'])->where(['id' => '[0-9]+'])->middleware("private-api");

Route::get('/users/api_keys', [UsersController::class, 'listApiKeys'])->middleware("private-api");
Route::get('/users/api_keys/{id}', [UsersController::class, 'getApiKey'])->where(['id' => '[0-9]+'])->middleware("private-api");
Route::post('/users/api_keys', [UsersController::class, 'createApiKey'])->middleware("private-api");
Route::put('/users/api_keys/{id}', [UsersController::class, 'updateApiKey'])->where(['id' => '[0-9]+'])->middleware("private-api");
Route::put('/users/api_keys/{id}/regenerate', [UsersController::class, 'regenerateApiKey'])->where(['id' => '[0-9]+'])->middleware("private-api");
Route::delete('/users/api_keys/{id}', [UsersController::class, 'revokeApiKey'])->where(['id' => '[0-9]+'])->middleware("private-api");

Route::get('/posts', [PostsController::class, 'get']);
Route::get('/posts/search/', [PostsController::class, 'search']);
Route::get('/posts/{id}', [PostsController::class, 'show']);
Route::post('/posts', [PostsController::class, 'store'])->middleware("private-api");
Route::put('/posts/{id}', [PostsController::class, 'update'])->where(['page' => '[0-9]+'])->middleware("private-api");
Route::delete('/posts/{id}', [PostsController::class, 'destroy'])->where(['page' => '[0-9]+'])->middleware("private-api");

Route::get('/categories', [CategoriesController::class, 'get']);
Route::get('/categories/{slug}', [CategoriesController::class, 'show']);
Route::put('/categories/{slug}', [CategoriesController::class, 'update'])->middleware("private-api");
Route::delete('/categories/{slug}', [CategoriesController::class, 'destroy'])->middleware("private-api");

Route::get('/tags', [TagsController::class, 'get']);
Route::get('/tags/{slug}', [TagsController::class, 'show']);
Route::get('/tags/{slugs}', [TagsController::class, 'showMultiple']);
Route::put('/tags/{slug}', [TagsController::class, 'update'])->middleware("private-api");
Route::delete('/tags/{slug}', [TagsController::class, 'destroy'])->middleware("private-api");

Route::get('/directory', [FileController::class, 'getDirectory'])->middleware("private-api");
Route::post('/directory', [FileController::class, 'makeDirectory'])->middleware("private-api");
Route::delete('/directory', [FileController::class, 'rmDirectory'])->middleware("private-api");
Route::get('/directory/tree', [FileController::class, 'getDirectoryTree'])->middleware("private-api");
Route::get('/file', [FileController::class, 'getFile'])->middleware("private-api");
Route::post('/file', [FileController::class, 'uploadFile'])->middleware("private-api");
Route::delete('/file', [FileController::class, 'deleteFile'])->middleware("private-api");
Route::put('/file', [FileController::class, 'moveFile'])->middleware("private-api");

Route::any('{all}', [ApiController::class, 'notFound'])->where("all", ".*");
