<?php

use App\Http\Controllers\Api\GroupController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/groups', [GroupController::class, 'index'])->name('api.groups.index');
Route::get('/groups/{group}', [GroupController::class, 'show'])->name('api.groups.show');
