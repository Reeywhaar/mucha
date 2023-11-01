<?php

use Illuminate\Support\Facades\Route;
use Mucha\Http\Controllers\Front\ThumbsController;

Route::get('/internal/thumbs/{url}', [ThumbsController::class, 'index'])->where('url', '.*')->middleware(["encrypt-cookies", "throttle:200,1"]);
