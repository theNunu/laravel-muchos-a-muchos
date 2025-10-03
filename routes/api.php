<?php

use App\Http\Controllers\Api\OptionController;
use App\Http\Controllers\Api\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/roles/assign-option', [RoleController::class, 'assignOption']);

Route::post('/options', [OptionController::class, 'store']);
Route::get('/options', [OptionController::class, 'index']);
Route::get('/anything', [OptionController::class, 'anything']);

