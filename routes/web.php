<?php

use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// GET = MENGAMBIL DATA

// POST, PUT/PATCH, DELETE
Route::post('/', function () {
    return view('welcome');
});

Route::resource('/tugas', TugasController::class);

// Route::get('/test', )

// Auth::routes();
