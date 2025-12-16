<?php

use App\Http\Controllers\DownloadFileController;
use App\Http\Controllers\SpaController;
use Illuminate\Support\Facades\Route;

Route::get('/file/public/{uuid}', [DownloadFileController::class, 'publicFile'])->name('file_public');

Route::get('/{any}', SpaController::class)->where('any', '.*');
