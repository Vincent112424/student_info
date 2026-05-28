<?php

use App\Http\Controllers\StudentinfoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('studentinfo', StudentinfoController::class);
