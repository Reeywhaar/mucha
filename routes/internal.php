<?php

use Illuminate\Support\Facades\Route;

Route::get('/internal/thumbs/{url}', 'Front\ThumbsController@index')->where('url', '.*')->middleware(["encrypt-cookies", "throttle:200,1"]);
