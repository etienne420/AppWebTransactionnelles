<?php

use App\Http\Controllers\Api\JeuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SessionTokenController;
use Illuminate\Http\Request;

Route::apiResource('jeux', JeuController::class)
    ->names('api.jeux')
    ->middleware('throttle:60,1')
    ->only(['index', 'show'])
    ->parameters(['jeux' => 'jeu']);

Route::post('login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1');

Route::post('logout', [SessionTokenController::class, 'destroy'])
    ->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::apiResource('jeux', JeuController::class)
        ->parameters(['jeux' => 'jeu'])
        ->names('api.jeux')
        ->only(['store', 'update', 'destroy']);
});

Route::get('/me', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'user' => [
            'name' => $user->name,
        ],
    ]);
})->middleware('auth:sanctum');