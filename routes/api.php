<?php

use App\Http\Controllers\Api\EventManagementApiController;
use App\Http\Controllers\Api\PaymentsApiController;
use App\Http\Controllers\Api\ThemesApiController;
use App\Http\Controllers\Api\VoucherApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('event_management_api', App\Http\Controllers\Api\EventManagementApiController::class);
Route::get('event_management_api/{id_event}/get_by_id',[EventManagementApiController::class,'getById']);

Route::apiResource('voucher_api',VoucherApiController::class);
Route::put('voucher_api/{id_event}/update_status',[VoucherApiController::class,'update_status']);

Route::apiResource('themes_api',ThemesApiController::class);
Route::get('themes_api/{id_event}/list',[ThemesApiController::class,'list']);

Route::apiResource('payments_api',PaymentsApiController::class);