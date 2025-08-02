<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JalanKondisiController;
use App\Http\Controllers\ExportController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/jalan', [JalanKondisiController::class, 'index']);
Route::post('/jalan', [JalanKondisiController::class, 'store']);
Route::get('/export', [ExportController::class, 'export']);