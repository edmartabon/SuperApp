<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Serve SPA for all routes (Vue handles routing)
Route::view('{any}', 'app')->where('any', '.*');