<?php

use App\Http\Controllers\Api\EquipoController;
use Illuminate\Support\Facades\Route;

Route::get('/equipos', [EquipoController::class, 'index']);
Route::post('/validar-equipos', [EquipoController::class, 'validar']);
Route::get('/health', fn () => response()->json(['status' => 'ok']));
