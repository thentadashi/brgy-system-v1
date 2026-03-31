<?php

use App\Modules\Documents\Controllers\DocumentRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('documents', DocumentRequestController::class);
    Route::patch('documents/{document}/verify', [DocumentRequestController::class, 'verify'])
        ->name('documents.verify');
    Route::patch('documents/{document}/approve', [DocumentRequestController::class, 'approve'])
        ->name('documents.approve');
    Route::patch('documents/{document}/reject', [DocumentRequestController::class, 'reject'])
        ->name('documents.reject');
    Route::patch('documents/{document}/release', [DocumentRequestController::class, 'release'])
        ->name('documents.release');
    Route::post('documents/{document}/print', [DocumentRequestController::class, 'print'])
        ->name('documents.print');
});
