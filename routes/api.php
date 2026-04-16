<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BienController;
use App\Http\Controllers\ImageBienController;

// 🔐 Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🔒 Route protégée (token requis)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

// 📋 Biens (publiques - lecture)
Route::get('/biens', [BienController::class, 'AfficherBien']);
Route::get('/biens/{id}', [BienController::class, 'afficherDetailed']);
Route::get('/biens/filtre/search', [BienController::class, 'filtrerBiens']);
Route::get('/biens/{bienId}/images', [ImageBienController::class, 'afficherImagesBien']);

// 🛡️ Routes admin (protégées)
Route::middleware('auth:api')->group(function () {
    // CRUD Biens
    Route::post('/admin/biens', [BienController::class, 'ajouterBien']);
    Route::put('/admin/biens/{id}', [BienController::class, 'modifierBien']);
    Route::delete('/admin/biens/{id}', [BienController::class, 'supprimerBien']);

    // Images
    Route::post('/admin/biens/{bienId}/images', [ImageBienController::class, 'ajouterImage']);
    Route::put('/images/{id}', [ImageBienController::class, 'modifierImage']);
    Route::delete('/images/{id}', [ImageBienController::class, 'supprimerImage']);
});