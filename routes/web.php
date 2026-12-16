<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Auth::routes();

Route::resource('users', UserController::class);

Route::resource('blogs', BlogController::class);

Route::resource('trash', TrashController::class);