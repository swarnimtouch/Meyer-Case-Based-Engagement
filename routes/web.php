<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CaseController as AdminCaseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\DoctorCaseController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorQuestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DoctorController::class, 'create'])->name('doctors.create');
Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
Route::get('/login', [DoctorController::class, 'login'])->name('doctor.login');
Route::post('/login', [DoctorController::class, 'authenticate'])->name('doctor.login.store');

Route::prefix('assessment')->name('doctor.')->group(function () {
    Route::middleware('doctor.auth')->group(function () {
        Route::post('/logout', [DoctorController::class, 'destroy'])->name('logout');
        Route::get('/cases', [DoctorCaseController::class, 'index'])->name('cases');
        Route::get('/cases/{caseNumber}', [DoctorCaseController::class, 'show'])->whereNumber('caseNumber')->name('case.show');
        Route::post('/cases/{caseNumber}/retake', [DoctorCaseController::class, 'retake'])->whereNumber('caseNumber')->name('case.retake');
        Route::get('/questions', [DoctorQuestionController::class, 'index'])->name('questions');
        Route::post('/questions/{question}', [DoctorQuestionController::class, 'store'])->name('questions.store');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/doctors', [AdminDoctorController::class, 'index'])->name('doctors.index');
        Route::patch('/doctors/{doctor}/toggle', [AdminDoctorController::class, 'toggle'])->name('doctors.toggle');
        Route::delete('/doctors/{doctor}', [AdminDoctorController::class, 'destroy'])->name('doctors.destroy');
        Route::get('/responses/export', [AdminDoctorController::class, 'export'])->name('responses.export');
        Route::middleware('admin.only')->group(function () {
            Route::patch('/cases/{case}/toggle', [AdminCaseController::class, 'toggle'])->name('cases.toggle');
            Route::resource('cases', AdminCaseController::class)->except('show');
            Route::patch('/questions/{question}/toggle', [AdminQuestionController::class, 'toggle'])->name('questions.toggle');
            Route::resource('questions', AdminQuestionController::class)->except('show');
            Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        });
    });
});
