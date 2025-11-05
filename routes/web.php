<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerformanceTestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/performance-test', [PerformanceTestController::class, 'test']);
