<?php

use App\Modules\Core\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/resident-portal', [PortalController::class, 'residentPortal'])->name('resident.portal');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [PortalController::class, 'adminDashboard'])->name('dashboard');
});
