<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZestawController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('', [ZestawController::class, 'home']);
Route::get('{id}', [ZestawController::class, 'show']);
