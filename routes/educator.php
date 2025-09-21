<?php

use App\Http\Controllers\EducatorAdminController\EducatorAuthPanelController;
use App\Http\Controllers\EducatorAdminController\EducatorDashboardPanelController;
use App\Http\Middleware\EducatorAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/educator/login', function () {
    return redirect()->route('educator.panelLogin');
});

Route::get('/educator/admin', function () {
    return redirect()->route('educator.panelLogin');
});

Route::get('/educator/admin-login', [EducatorAuthPanelController::class, 'educatorPanelLogin'])->name('educator.panelLogin');
Route::post('/educator/login-submit', [EducatorAuthPanelController::class, 'educatorPanelLoginSubmit'])->name('educator.panelLoginSubmit');
Route::post('/educator/logout', [EducatorAuthPanelController::class, 'educatorPanelLogout'])->name('educator.panelLogout');


Route::prefix('educator/')->middleware([EducatorAdminMiddleware::class])->name('educator.')->group(function () {

    //Dashboard Routes 
    Route::get('dashboard', [EducatorDashboardPanelController::class, 'educatorDashboard'])->name('dashboardPanel');

    
});
