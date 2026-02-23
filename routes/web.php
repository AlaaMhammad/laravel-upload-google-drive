<?php

use App\Http\Controllers\GoogleDriveController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::controller(GoogleDriveController::class)->group(function () {
    Route::get('file-upload', 'index')->name('file-upload');
    Route::post('file-upload', 'uploadFileToDrive');
});
