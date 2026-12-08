<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\ClassificationController;

Route::get('classifications/export', [ClassificationController::class, 'export'])
    ->name('classifications.export');
Route::post('classifications/import', [ClassificationController::class, 'import'])
    ->name('classifications.import');

Route::resource('classifications', ClassificationController::class);
