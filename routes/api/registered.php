<?php

require_once('items/budget.php');
require_once('items/account.php');
require_once('items/user.php');

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\AuthUserController;
use App\Http\Controllers\Api\Lists\AccountListController;
use App\Http\Controllers\Api\Lists\RoleListController;
use App\Http\Controllers\Api\Lists\UserGroupedDepartmentController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\RoutesController;
use App\Http\Controllers\Api\Yandex\YandexAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Lists\ManagerListController;

Route::get('/routes', RoutesController::class)->name('routes');

Route::get('/auth', AuthUserController::class)->name('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('yandex/auth', YandexAuthController::class)->name('yandex.auth');

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::put('/notifications/{notification}', [NotificationController::class, 'update'])->name('notifications.update');

Route::prefix('list')->name('list.')->group(function () {
    Route::get('/account', AccountListController::class)->name('account');
    Route::get('/users-grouped-department', UserGroupedDepartmentController::class)->name('users-grouped-department');
    Route::get('/role', RoleListController::class)->name('role');
    Route::get('/manager', ManagerListController::class)->name('manager');
});
