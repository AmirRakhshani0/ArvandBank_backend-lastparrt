<?php

use App\Http\Controllers\UserprofileController;
use Illuminate\Support\Facades\Route;

// مسیرهای عمومی (بدون نیاز به لاگین)
Route::post('/login', [UserprofileController::class, 'login']);
Route::post('/userprofile/save', [UserprofileController::class, 'save']);

// مسیرهای حفاظت شده (نیاز به توکن Sanctum دارند)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [UserprofileController::class, 'me']);
    Route::get('/userprofile/index', [UserprofileController::class, 'index']);
    Route::get('/userprofile/{userprofile}/show', [UserprofileController::class, 'show']);
    // Route::put('/userprofile/{userprofile}/update', [UserprofileController::class, 'update']);
    Route::delete('/userprofile/{userprofile}/delete', [UserprofileController::class, 'delete']);
    Route::post('/userprofile/{id}/update', [UserprofileController::class, 'update']);

});
