<?php

use App\Http\Controllers\Api\Account\AccountsController;
use App\Http\Controllers\Api\Account\AccountBulkActionController;

Route::prefix('/accounts')->group(function () {
    Route::get('/', [AccountsController::class, 'index'])->name('accounts.index');
    Route::post('/', [AccountsController::class, 'store'])->name('accounts.store');
    Route::get('/{account}', [AccountsController::class, 'show'])->name('accounts.show');
    Route::put('/{account}', [AccountsController::class, 'update'])->name('accounts.update');
    Route::post('/bulk-action', AccountBulkActionController::class)->name('accounts.bulk-action');
});
