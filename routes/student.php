<?php

use App\Http\Controllers\StudentAdminController\StudentAuthPanelController;
use App\Http\Controllers\StudentAdminController\StudentDashboardPanelController;
use App\Http\Middleware\StudentAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/student/login', function () {
    return redirect()->route('student.panelLogin');
});

Route::get('/student/admin', function () {
    return redirect()->route('student.panelLogin');
});

Route::get('/student/admin-login', [StudentAuthPanelController::class, 'studentPanelLogin'])->name('student.panelLogin');
Route::post('/student/login-submit', [StudentAuthPanelController::class, 'studentPanelLoginSubmit'])->name('student.panelLoginSubmit');
Route::post('/student/logout', [StudentAuthPanelController::class, 'studentPanelLogout'])->name('student.panelLogout');


Route::prefix('student/')->middleware([StudentAdminMiddleware::class])->name('student.')->group(function () {

    //Dashboard Routes 
    Route::get('dashboard', [StudentDashboardPanelController::class, 'studentDashboard'])->name('dashboardPanel');
});
