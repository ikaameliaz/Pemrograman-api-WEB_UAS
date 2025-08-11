<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Tanpa Token)
|--------------------------------------------------------------------------
*/

// CRUD Mahasiswa bebas akses (tanpa JWT)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show']);
Route::get('/mahasiswa/id/{id}', [MahasiswaController::class, 'showById']);
Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);
Route::delete('/mahasiswa/{nim}', [MahasiswaController::class, 'destroy']);

// Registrasi dan login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| JWT PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('jwt.auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
});

/*
|--------------------------------------------------------------------------
| BASIC AUTH ROUTE
|--------------------------------------------------------------------------
*/
Route::middleware('auth.basic')->get('/dosen', function () {
    return response()->json([
        'message' => 'Berhasil akses dengan Basic Auth'
    ]);
});

/*
|--------------------------------------------------------------------------
| OPTIONAL: RESOURCE ROUTES (Jika tidak pakai manual)
|--------------------------------------------------------------------------
| Gunakan ini hanya jika kamu tidak menuliskan route satu per satu di atas
*/
// Route::apiResource('mahasiswa', MahasiswaController::class);
// Route::apiResource('dosen', DosenController::class);

/*
|--------------------------------------------------------------------------
| API KEY PROTECTED ROUTE (Jika dipakai)
|--------------------------------------------------------------------------
*/
Route::middleware('api.key')->get('/data', function () {
    return response()->json([
        'status' => true,
        'message' => 'Access granted',
        'data' => 'Your protected data',
    ]);
});



