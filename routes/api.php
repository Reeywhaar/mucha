<?php

use Illuminate\Support\Facades\Route;

Route::get('/config', 'ApiController@config')->middleware("private-api");
Route::get('/preferences', 'PreferencesController@get')->middleware("private-api");
Route::put('/preferences', 'PreferencesController@put')->middleware("private-api");

Route::post('/users/login', 'UsersController@login')->middleware(['api', 'encrypt-cookies', 'add-cookies', 'session']);
Route::post('/users/logout', 'UsersController@logout')->middleware("private-api");
Route::get('/users/posts', 'UsersController@userPosts')->middleware("private-api");
Route::get('/users/categories', 'UsersController@userCategories')->middleware("private-api");
Route::get('/users/tags', 'UsersController@userTags')->middleware("private-api");
Route::get('/users', 'UsersController@get')->middleware("private-api");
Route::post('/users', 'UsersController@store')->middleware("private-api");
Route::put('/users', 'UsersController@update')->middleware("private-api");
Route::post('/users/reset_request', 'UsersController@reset_request')->middleware("private-api");
Route::post('/users/password_restore', 'UsersController@password_restore')->middleware("private-api");
Route::delete('/users/{id}', 'UsersController@destroy')->where(['id' => '[0-9]+'])->middleware("private-api");

Route::get('/users/api_keys', 'UsersController@listApiKeys')->middleware("private-api");
Route::get('/users/api_keys/{id}', 'UsersController@getApiKey')->where(['id' => '[0-9]+'])->middleware("private-api");
Route::post('/users/api_keys', 'UsersController@createApiKey')->middleware("private-api");
Route::put('/users/api_keys/{id}', 'UsersController@updateApiKey')->where(['id' => '[0-9]+'])->middleware("private-api");
Route::put('/users/api_keys/{id}/regenerate', 'UsersController@regenerateApiKey')->where(['id' => '[0-9]+'])->middleware("private-api");
Route::delete('/users/api_keys/{id}', 'UsersController@revokeApiKey')->where(['id' => '[0-9]+'])->middleware("private-api");

Route::get('/posts', 'PostsController@get');
Route::get('/posts/search/', 'PostsController@search');
Route::get('/posts/{id}', 'PostsController@show');
Route::post('/posts', 'PostsController@store')->middleware("private-api");
Route::put('/posts/{id}', 'PostsController@update')->where(['page' => '[0-9]+'])->middleware("private-api");
Route::delete('/posts/{id}', 'PostsController@destroy')->where(['page' => '[0-9]+'])->middleware("private-api");

Route::get('/categories', 'CategoriesController@get');
Route::get('/categories/{slug}', 'CategoriesController@show');
Route::put('/categories/{slug}', 'CategoriesController@update')->middleware("private-api");
Route::delete('/categories/{slug}', 'CategoriesController@destroy')->middleware("private-api");

Route::get('/tags', 'TagsController@get');
Route::get('/tags/{slug}', 'TagsController@show');
Route::get('/tags/{slugs}', 'TagsController@showMultiple');
Route::put('/tags/{slug}', 'TagsController@update')->middleware("private-api");
Route::delete('/tags/{slug}', 'TagsController@destroy')->middleware("private-api");

Route::get('/directory', 'FileController@getDirectory')->middleware("private-api");
Route::post('/directory', 'FileController@makeDirectory')->middleware("private-api");
Route::delete('/directory', 'FileController@rmDirectory')->middleware("private-api");
Route::get('/directory/tree', 'FileController@getDirectoryTree')->middleware("private-api");
Route::get('/file', 'FileController@getFile')->middleware("private-api");
Route::post('/file', 'FileController@uploadFile')->middleware("private-api");
Route::delete('/file', 'FileController@deleteFile')->middleware("private-api");
Route::put('/file', 'FileController@moveFile')->middleware("private-api");

Route::any('{all}', 'ApiController@notFound')->where("all", ".*");
