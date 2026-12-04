<?php

use Illuminate\Support\Facades\Route;
Use App\Http\Controllers\DocumentController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('documents/view', function () {
    return view('documents.index');
});
Route::resource('documents', DocumentController::class);
Route::post('/documents/options', [DocumentController::class, 'options'])->name('documents.options');
