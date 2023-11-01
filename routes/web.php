<?php

use Illuminate\Support\Facades\Route;
use Mucha\Http\Controllers\Backend\DashboardController;
use Mucha\Http\Controllers\Backend\UsersController;
use Mucha\Http\Controllers\Front\PagesController;
use Mucha\Http\Controllers\Front\PostsController;
use Mucha\Http\Controllers\XML\XMLController;

//backend
Route::get('/users/login', [UsersController::class, 'login'])->middleware(["force-ssl"]);
Route::get('/users/logout', [UsersController::class, 'logout'])->middleware(["web", "auth", "force-ssl"]);
Route::get('/users/reset_password', [UsersController::class, 'reset_password'])->middleware(["force-ssl"]);
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(["web", "auth", "force-ssl"]);
Route::post('/dashboard/posts/preview', [DashboardController::class, 'preview'])->middleware(["web", "auth", "force-ssl"]);
Route::get('/dashboard/{all}', [DashboardController::class, "index"])->where('all', '.*')->middleware(["web", "auth", "force-ssl"]);

//front
Route::get('/', [PostsController::class, 'page']);
Route::get('/search', [PostsController::class, 'search']);
Route::get('/all', [PostsController::class, 'all']);
Route::get('/all/page/{page}', [PostsController::class, 'all']);
Route::get('/rss', [XMLController::class, 'rss']);
Route::get('/rss/{category}', [XMLController::class, 'rss']);
Route::get('/sitemap', [XMLController::class, 'sitemapHTTP']);
Route::get('/sitemap.xml', [XMLController::class, 'sitemapXML']);
Route::get('/sitemap.json', [XMLController::class, 'sitemapJSON']);
Route::get('/page/{page}', [PostsController::class, 'page']);

Route::get('/{note}', [PagesController::class, 'showPage']);

Route::get('/tag/{slug}', [PostsController::class, 'tags'])->name("showTag");
Route::get('/tag/{slug}/page/{page}', [PostsController::class, 'tags']);
Route::get('/{category}', [PostsController::class, 'category'])->name('showCategory');
Route::get('/{category}/page/{page}', [PostsController::class, 'category']);
Route::get('/{slug}', [PostsController::class, 'showPost'])->name('showPost');
Route::get('/{category}/{slug}', [PostsController::class, 'showPostWithCategory']);
