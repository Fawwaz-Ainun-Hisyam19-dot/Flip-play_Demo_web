<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreatorStudioController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserCollectionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - FlipPlay REST API (Modul 4 & Modul 5)
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. PUBLIC ROUTES (Dapat diakses tanpa token JWT)
// =========================================================================
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::get('media', [MediaController::class, 'index']);
Route::get('media/{medium}', [MediaController::class, 'show']);

// =========================================================================
// 2. PROTECTED ROUTES (Wajib membawa JWT Bearer Token -> middleware auth:api)
// =========================================================================
Route::middleware('auth:api')->group(function () {

    // Autentikasi sesi aktif
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // Data pengguna & koleksi pribadi (dapat diakses role 'user' dan 'creator')
    Route::get('users', [UserController::class, 'index']);
    Route::get('users/{user}', [UserController::class, 'show']);

    Route::get('users/{user}/collections', [UserCollectionController::class, 'index']);
    Route::post('users/{user}/collections', [UserCollectionController::class, 'store']);
    Route::delete('users/{user}/collections/{medium}', [UserCollectionController::class, 'destroy']);

    // =====================================================================
    // 3. CREATOR STUDIO & MANAJEMEN KONTEN (Khusus role 'creator' -> RBAC)
    // =====================================================================
    Route::middleware('role:creator')->group(function () {
        // Creator Studio CRUD & File Upload Thumbnail
        Route::prefix('creator')->group(function () {
            Route::apiResource('media', CreatorStudioController::class)
                ->parameters(['media' => 'medium'])
                ->names('creator.media');

            Route::post('media/{medium}/thumbnail', [CreatorStudioController::class, 'uploadThumbnail'])
                ->name('creator.media.thumbnail');
        });

        // Proteksi endpoint tulis/ubah/hapus pada katalog media utama
        Route::post('media', [MediaController::class, 'store']);
        Route::match(['put', 'patch'], 'media/{medium}', [MediaController::class, 'update']);
        Route::delete('media/{medium}', [MediaController::class, 'destroy']);
    });
});
