<?php

use Illuminate\Support\Facades\Route;

Route::get('/thumbs/{url}', 'Front\ThumbsController@index')->where('url', '.*')->middleware(["encrypt-cookies", "throttle:200,1"]);
