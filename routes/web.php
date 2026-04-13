<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZestawController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', [ZestawController::class, 'home']);
