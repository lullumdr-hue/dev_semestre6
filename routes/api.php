<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategorieController;
use App\Http\Controllers\API\EmpruntController;
use App\Http\Controllers\API\LivreController;
use App\Http\Controllers\API\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Bibliothèque Universitaire
|--------------------------------------------------------------------------
| Rôles : admin, bibliothecaire, etudiant
*/

// ----------------------- Authentification (publique) -----------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ----------------------- Routes protégées (Sanctum) -----------------------
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    // ---------- Catégories : CRUD Admin/Bibliothécaire | Read Étudiant ----------
    Route::get('/categories', [CategorieController::class, 'index']);
    Route::get('/categories/{categorie}', [CategorieController::class, 'show']);

    Route::middleware('role:admin,bibliothecaire')->group(function () {
        Route::post('/categories', [CategorieController::class, 'store']);
        Route::put('/categories/{categorie}', [CategorieController::class, 'update']);
        Route::patch('/categories/{categorie}', [CategorieController::class, 'update']);
        Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy']);
    });

    // ---------- Livres : CRUD Admin/Bibliothécaire | Read Étudiant ----------
    Route::get('/livres', [LivreController::class, 'index']); // ?search=...&categorie=ID
    Route::get('/livres/{livre}', [LivreController::class, 'show']);

    Route::middleware('role:admin,bibliothecaire')->group(function () {
        Route::post('/livres', [LivreController::class, 'store']);
        Route::put('/livres/{livre}', [LivreController::class, 'update']);
        Route::patch('/livres/{livre}', [LivreController::class, 'update']);
        Route::delete('/livres/{livre}', [LivreController::class, 'destroy']);
    });

    // ---------- Emprunts ----------
    // Admin / Bibliothécaire : lecture globale de tous les emprunts
    Route::middleware('role:admin,bibliothecaire')->group(function () {
        Route::get('/emprunts', [EmpruntController::class, 'index']);
    });

    // Étudiant : ses propres emprunts, création, retour
    Route::middleware('role:etudiant')->group(function () {
        Route::get('/emprunts/mine', [EmpruntController::class, 'mine']);
        Route::post('/emprunts', [EmpruntController::class, 'store']);
        Route::patch('/emprunts/{emprunt}/retour', [EmpruntController::class, 'retour']);
    });

    // Consultation d'un emprunt précis : accessible aux 3 rôles (contrôle fin dans le contrôleur)
    Route::get('/emprunts/{emprunt}', [EmpruntController::class, 'show']);

    // ---------- Utilisateurs : CRUD Admin | Read Bibliothécaire | Read profil Étudiant ----------
    Route::get('/profile', [UserController::class, 'profile']);

    Route::middleware('role:admin,bibliothecaire')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{user}', [UserController::class, 'show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::patch('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
});
