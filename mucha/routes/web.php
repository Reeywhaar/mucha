<?php
//backend
Route::get('/users/login', 'Backend\UsersController@login')->middleware(["force-ssl"]);
Route::get('/users/logout', 'Backend\UsersController@logout')->middleware(["web", "auth", "force-ssl"]);
Route::get('/users/reset_password', 'Backend\UsersController@reset_password')->middleware(["force-ssl"]);
Route::get('/dashboard', 'Backend\DashboardController@index')->middleware(["web", "auth", "force-ssl"]);
Route::post('/dashboard/posts/preview', 'Backend\DashboardController@preview')->middleware(["web", "auth", "force-ssl"]);
Route::get('/dashboard/{all}', 'Backend\DashboardController@index')->where('all', '.*')->middleware(["web", "auth", "force-ssl"]);


//front


Route::get('/', 'Front\PostsController@page');
Route::get('/thumbs/{url}', 'Front\ThumbsController@index')->where('url', '.*')->middleware(["web", "throttle:200,1"]);
Route::get('/search', 'Front\PostsController@search');
Route::get('/all', 'Front\PostsController@all');
Route::get('/all/page/{page}', 'Front\PostsController@all');
Route::get('/rss', 'XML\XMLController@rss');
Route::get('/rss/{category}', 'XML\XMLController@rss');
Route::get('/sitemap', 'XML\XMLController@sitemapHTTP');
Route::get('/sitemap.xml', 'XML\XMLController@sitemapXML');
Route::get('/sitemap.json', 'XML\XMLController@sitemapJSON');
Route::get('/page/{page}', 'Front\PostsController@page');

Route::get('/{note}', 'Front\PagesController@showPage');

Route::get('/tag/{slug}', [
	'uses' => 'Front\PostsController@tags',
	'as' => 'showTag',
]);
Route::get('/tag/{slug}/page/{page}', 'Front\PostsController@tags');
Route::get('/{category}', [
	'uses' => 'Front\PostsController@category',
	'as' => 'showCategory',
]);
Route::get('/{category}/page/{page}', 'Front\PostsController@category');
Route::get('/{slug}', [
	'uses' => 'Front\PostsController@showPost',
	'as' => 'showPost',
]);
Route::get('/{category}/{slug}', [
	'uses' => 'Front\PostsController@showPostWithCategory',
]);



