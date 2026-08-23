<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PickController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CurrentSeasonController;
use App\Http\Controllers\SeasonController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StatsController;

Route::get('/', [HomeController::class, 'home'])->name('home');

// Route::get('/picks', [PickController::class, 'picks']);
// Route::get('/picks/{id}', [PickController::class, 'picksWeek']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');

Route::get('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::post('/account', [UserController::class, 'update'])
    ->name('account.update');

Route::get('/history/{year}', [HistoryController::class, 'historyByYear']);
Route::get('/history', [HistoryController::class, 'history'])->name('history-home');

Route::get('/stats', [StatsController::class, 'stats'])->name('stats-home');
Route::get('/stats/{name?}', [StatsController::class, 'StatsByName']);

Route::get('/current', [CurrentSeasonController::class, 'current'])->name('current-season');
Route::get('/current/{week?}', [CurrentSeasonController::class, 'currentWeek']);

Route::get('/picks/view/{week?}', [PickController::class, 'viewPicks']);

Route::middleware('auth')->group(function () {
    Route::get('/account', [UserController::class, 'account']);
    Route::get('/admin', [AdminController::Class, 'adminHome'])->name('admin-home');
    Route::get('/enter-results', [ResultController::Class, 'enterResults']);
    Route::get('/recalculate-results', [ResultController::Class, 'recalculateResults']);
    Route::get('/update-picks', [PickController::Class, 'adminUpdatePicks']);
    Route::get('/create-season', [SeasonController::Class, 'createSeason']);
    Route::get('/edit-settings', [SettingController::Class, 'editSettings']);
    Route::get('/manage-users', [UserController::Class, 'adminManageUsers']);
    Route::get('/toggle-season-in-action', [SettingController::Class, 'toggleSeasonInAction']);
    Route::get('/picks/{week?}', [PickController::class, 'makePicks']);
    Route::post('/make-picks', [PickController::class, 'postMakePicks'])->name('make-pick-form-submit');
    Route::post('/enter-results', [ResultController::class, 'postEnterResults'])->name('enter-results-form-submit');
    Route::post('/recalculate-results', [ResultController::class, 'postRecalculateResults'])->name('recalculate-results-form-submit');
});
