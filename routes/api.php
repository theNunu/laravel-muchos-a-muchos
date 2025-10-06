<?php

use App\Http\Controllers\Api\OptionController;
use App\Http\Controllers\Api\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::get('/anything', [OptionController::class, 'anything']);

Route::get('/options', [OptionController::class, 'index']);
Route::get('/roles', [RoleController::class, 'index']);
Route::get('/roles/roles-with-options', [RoleController::class, 'indexRolesWithOptions']);

Route::post('/options', [OptionController::class, 'store']);
Route::post('/roles', [RoleController::class, 'store']);

Route::post('roles/assign-option', [RoleController::class, 'assignOption']);



