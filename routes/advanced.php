<?php

use App\Http\Controllers\AdvancedController;
use App\Http\Controllers\AdvancedAccountController;
use App\Http\Controllers\AdvancedActivityLogController;
use App\Http\Controllers\AdvancedUserController;
use App\Http\Middleware\LogAdvancedUsage;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\OrganisationController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\TransactionTypeController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'advanced',
    'as' => 'advanced.',
    'middleware' => ['auth', 'advanced.access', LogAdvancedUsage::class]
], function () {
    Route::get('/', [AdvancedController::class, 'index'])->name('index');
    Route::redirect('index', '/advanced');
    Route::get('account/profile', [AdvancedAccountController::class, 'editProfile'])->name('account.profile');
    Route::put('account/profile', [AdvancedAccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('account/settings', [AdvancedAccountController::class, 'settings'])->name('account.settings');
    Route::put('account/password', [AdvancedAccountController::class, 'updatePassword'])->name('account.password.update');
    Route::resource('users', AdvancedUserController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('activity-logs', [AdvancedActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::resource('organisations', OrganisationController::class);
    Route::resource('members', MemberController::class);
    Route::resource('transaction_types', TransactionTypeController::class);
    Route::resource('transactions', TransactionController::class);
    Route::resource('documents', DocumentController::class);
    // dashboard
});
