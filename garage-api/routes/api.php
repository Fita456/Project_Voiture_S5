<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VoitureController;
use App\Http\Controllers\Api\CatalogueController;
use App\Http\Controllers\Api\ProblemeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes publiques (sans middleware)
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Routes catalogue (publiques)
Route::prefix('catalogue')->group(function () {
    Route::get('/marques', [CatalogueController::class, 'getMarques']);
    Route::get('/types', [CatalogueController::class, 'getTypes']);
    Route::get('/sources-energie', [CatalogueController::class, 'getSourcesEnergie']);
    Route::get('/defauts', [CatalogueController::class, 'getDefauts']);
    Route::get('/etats', [CatalogueController::class, 'getEtats']);
    Route::get('/all', [CatalogueController::class, 'getAll']);
});

// Route de debug
Route::get('/debug/user/{email}', function($email, App\Services\FirestoreService $firestore) {
    $user = $firestore->findUserByEmail($email);
    
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
    
    // Masquer le mot de passe
    $userDisplay = $user;
    if (isset($userDisplay['mot_de_passe'])) {
        $userDisplay['mot_de_passe_preview'] = substr($user['mot_de_passe'], 0, 30) . '...';
        $userDisplay['is_bcrypt'] = preg_match('/^\$2y\$/', $user['mot_de_passe']);
        unset($userDisplay['mot_de_passe']);
    }
    
    return response()->json([
        'user' => $userDisplay
    ]);
});

// Routes protégées (avec middleware)
Route::middleware(['auth.api'])->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Voitures
    Route::prefix('voitures')->group(function () {
        Route::get('/', [VoitureController::class, 'index']);
        Route::post('/', [VoitureController::class, 'store']);
        Route::get('/{id}', [VoitureController::class, 'show']);
        Route::put('/{id}', [VoitureController::class, 'update']);
        Route::delete('/{id}', [VoitureController::class, 'destroy']);
        Route::get('/{id}/problemes', [VoitureController::class, 'getProblemes']);
    });

    // Problèmes
    Route::prefix('problemes')->group(function () {
        Route::post('/', [ProblemeController::class, 'store']);
        Route::put('/{id}', [ProblemeController::class, 'update']);
        Route::delete('/{id}', [ProblemeController::class, 'destroy']);
    });
});