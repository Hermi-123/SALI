<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

Route::get('/admin', function () {
    return view('admin');
})->where('any', '.*');

Route::post('/api/admin/login', [\App\Http\Controllers\AdminAuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/api/admin/user', [\App\Http\Controllers\AdminAuthController::class, 'check']);
    Route::post('/api/admin/logout', [\App\Http\Controllers\AdminAuthController::class, 'logout']);
    Route::apiResource('/api/admin/products', \App\Http\Controllers\Api\ProductController::class);
    Route::get('/api/admin/inquiries', [\App\Http\Controllers\Api\InquiryController::class, 'index']);
    Route::get('/api/admin/inquiries/{inquiry}', [\App\Http\Controllers\Api\InquiryController::class, 'show']);
    Route::delete('/api/admin/inquiries/{inquiry}', [\App\Http\Controllers\Api\InquiryController::class, 'destroy']);
    Route::post('/api/admin/inquiries/read-all', [\App\Http\Controllers\Api\InquiryController::class, 'markAllRead']);
});

Route::post('/api/inquiry', [\App\Http\Controllers\ContactController::class, 'submit']);

Route::get('{any}', function () {
    return view('app');
})->where('any', '.*');
