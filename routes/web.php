<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReaderController;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', [ReaderController::class, 'index'])->name('reader');
Route::post('/pdf-read', [ReaderController::class, 'pdfRead'])->name('pdf-read');
