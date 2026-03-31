<?php

use App\Modules\Households\Controllers\HouseholdController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('households', HouseholdController::class);
});
