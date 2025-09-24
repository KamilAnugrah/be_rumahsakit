<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KarirController;
use App\Http\Controllers\Api\BerandaController;
use App\Http\Controllers\Api\LayananController;
use App\Http\Controllers\Api\FasilitasController;
use App\Http\Controllers\Api\KontakKamiController;
use App\Http\Controllers\API\TentangKamiController;
use App\Http\Controllers\Api\BeritaArtikelController;
use App\Http\Controllers\Api\DokterTenagaMedisController;
use App\Http\Controllers\Api\InformasiPasienPengunjungController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/tentang-kami', [TentangKamiController::class, 'index']);
Route::post('/tentang-kami', [TentangKamiController::class, 'store']);

Route::get('/kontak-kami', [KontakKamiController::class, 'index']);
Route::post('/kontak-kami', [KontakKamiController::class, 'store']);
Route::delete('/kontak-kami/{id}', [KontakKamiController::class, 'destroy']);

Route::get('/karir', [KarirController::class, 'index']);
Route::get('/karir/{id}', [KarirController::class, 'show']);
Route::post('/karir', [KarirController::class, 'store']);
Route::put('/karir/{id}', [KarirController::class, 'update']);
Route::delete('/karir/{id}', [KarirController::class, 'destroy']);

Route::get('/beranda', [BerandaController::class, 'index']);

Route::get('/berita-artikel', [BeritaArtikelController::class, 'index']);
Route::get('/berita-artikel', [BeritaArtikelController::class, 'index']);
Route::get('/berita-artikel/{id}', [BeritaArtikelController::class, 'show']);
Route::post('/berita-artikel', [BeritaArtikelController::class, 'store']);
Route::put('/berita-artikel/{id}', [BeritaArtikelController::class, 'update']);
Route::delete('/berita-artikel/{id}', [BeritaArtikelController::class, 'destroy']);


Route::apiResource('layanan', LayananController::class);


Route::get('/dokter-tenaga-medis', [DokterTenagaMedisController::class, 'index']);
Route::post('/dokter-tenaga-medis', [DokterTenagaMedisController::class, 'store']);
Route::get('/dokter-tenaga-medis/{id}', [DokterTenagaMedisController::class, 'show']);
Route::put('/dokter-tenaga-medis/{id}', [DokterTenagaMedisController::class, 'update']);
Route::delete('/dokter-tenaga-medis/{id}', [DokterTenagaMedisController::class, 'destroy']);


// Route::apiResource('fasilitas', FasilitasController::class);

Route::post('fasilitas_rs', [FasilitasController::class, 'insert']);

    Route::get('/fasilitas', [FasilitasController::class, 'index']);


Route::apiResource('informasi-pasien-pengunjung', InformasiPasienPengunjungController::class);
