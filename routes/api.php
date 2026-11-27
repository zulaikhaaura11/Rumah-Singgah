<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\RoomController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthTokenController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('api.login');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::post('/logout', [AuthTokenController::class, 'logout'])->name('api.logout');

    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'data' => $request->user(),
        ]);
    })->name('api.user');

    Route::apiResource('rooms', RoomController::class)->names('api.rooms');
});
