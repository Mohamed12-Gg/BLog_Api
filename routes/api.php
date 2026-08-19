<?php

use App\Http\Controllers\api\PostController;
use Illuminate\Support\Facades\Route;

Route::resource('posts', PostController::class);
