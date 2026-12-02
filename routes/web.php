<?php

use Illuminate\Support\Facades\Route;
Use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FileController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('file/upload', [FileController::class, 'store'])->name('file.store');
Route::get('documents/view', function () {
    return view('documents.index');
});
Route::resource('documents', DocumentController::class);
Route::post('/documents/options', [DocumentController::class, 'options'])->name('documents.options');
