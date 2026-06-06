<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CutiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/request/pengajuan', [CutiController::class, 'formCuti']);
    Route::get('/request/list', [CutiController::class, 'allForm']);
    Route::post('/request/{idLaporan}/approval', [CutiController::class, 'adminApproval']);
});

Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'callbackFromGoogle']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
