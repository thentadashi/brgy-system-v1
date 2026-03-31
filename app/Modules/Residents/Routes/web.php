<?php

use App\Modules\Residents\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('residents', ResidentController::class);
});
