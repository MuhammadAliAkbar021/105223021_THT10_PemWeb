<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RestoranController;

// ===== MENU =====
Route::get('/menus', [MenuController::class, 'index']);      // GET semua menu
Route::get('/menus/{id}', [MenuController::class, 'show']); // GET 1 menu
Route::post('/menus', [MenuController::class, 'store']);    // POST tambah menu
Route::put('/menus/{id}', [MenuController::class, 'update']); // PUT update menu
Route::delete('/menus/{id}', [MenuController::class, 'destroy']); // DELETE menu


// ===== RESTORAN (OPTIONAL / NILAI PLUS) =====
Route::get('/restorans', [RestoranController::class, 'index']);
Route::get('/restorans/{id}', [RestoranController::class, 'show']);
Route::post('/restorans', [RestoranController::class, 'store']);
Route::put('/restorans/{id}', [RestoranController::class, 'update']);
Route::delete('/restorans/{id}', [RestoranController::class, 'destroy']);
