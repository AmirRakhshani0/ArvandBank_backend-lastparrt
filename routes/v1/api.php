<?php
use App\Http\Controllers\UserprofileController;
use App\Http\Controllers\BankcardController;
use Illuminate\Support\Facades\Route;

// مسیرهای عمومی
Route::post('/login', [UserprofileController::class, 'login']);
Route::post('/userprofile/save', [UserprofileController::class, 'save']);

// مسیرهای حفاظت شده
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [UserprofileController::class, 'me']);
    Route::get('/userprofile/index', [UserprofileController::class, 'index']);
    Route::get('/userprofile/{userprofile}/show', [UserprofileController::class, 'show']);
    Route::delete('/userprofile/{userprofile}/delete', [UserprofileController::class, 'delete']);
    Route::post('/userprofile/{id}/update', [UserprofileController::class, 'update']);
    
    // روت‌های مدیریت کارت‌های بانکی با نام صحیح کنترلر
    Route::get('/cards', [BankcardController::class, 'index']);          
    Route::post('/cards', [BankcardController::class, 'store']);         
    Route::post('/cards/{id}', [BankcardController::class, 'update']);   
    Route::delete('/cards/{id}', [BankcardController::class, 'destroy']); 
});