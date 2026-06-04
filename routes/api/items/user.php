<?php

use App\Http\Controllers\Api\User\UserBulkActionController;

Route::prefix('/users')->group(function () {
    Route::post('/bulk-action', UserBulkActionController::class)->name('users.bulk-action');
});
