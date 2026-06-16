<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ChatApiController;
use App\Http\Controllers\Api\MitraApiController;
use App\Http\Controllers\Api\PesananApiController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');
Route::post('/register', [AuthApiController::class, 'register'])->middleware('throttle:10,1');
Route::post('/daftar-mitra', [AuthApiController::class, 'daftarMitra'])->middleware('throttle:5,1');
Route::get('/harga-layanan', [PesananApiController::class, 'hargaLayanan']);

// Authenticated
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::put('/profil', [AuthApiController::class, 'updateProfil']);
    Route::post('/profil/foto', [AuthApiController::class, 'updateFotoProfil']);

    // Pesanan (User)
    Route::get('/user/stats', [PesananApiController::class, 'userStats']);
    Route::get('/mitra-terdekat', [PesananApiController::class, 'mitraTerdekat']);
    Route::post('/pesanan', [PesananApiController::class, 'store']);
    Route::get('/pesanan/aktif', [PesananApiController::class, 'aktif']);
    Route::get('/pesanan/{pesanan}', [PesananApiController::class, 'show']);
    Route::post('/pesanan/{pesanan}/cancel', [PesananApiController::class, 'cancel']);
    Route::get('/pesanan/{pesanan}/cek-bayar', [PesananApiController::class, 'cekPembayaran']);
    Route::get('/riwayat', [PesananApiController::class, 'riwayat']);
    Route::post('/pesanan/{pesanan}/rating', [PesananApiController::class, 'rating']);

    // Chat
    Route::get('/chat/inbox', [ChatApiController::class, 'inbox']);
    Route::get('/chat/{pesanan}/messages', [ChatApiController::class, 'messages']);
    Route::post('/chat/{pesanan}/send', [ChatApiController::class, 'send']);
    Route::get('/chat/unread', [ChatApiController::class, 'globalUnread']);

    // Mitra
    Route::prefix('mitra')->group(function () {
        Route::get('/dashboard', [MitraApiController::class, 'dashboard']);
        Route::post('/toggle-open', [MitraApiController::class, 'toggleOpen']);
        Route::get('/pesanan-masuk', [MitraApiController::class, 'pesananMasuk']);
        Route::get('/pesanan/incoming', [MitraApiController::class, 'checkIncoming']);
        Route::post('/pesanan/{pesanan}/terima', [MitraApiController::class, 'terimaPesanan']);
        Route::patch('/pesanan/{pesanan}/status', [MitraApiController::class, 'updateStatus']);
        Route::post('/pesanan/{pesanan}/cancel', [MitraApiController::class, 'cancelPesanan']);
        Route::get('/saldo', [MitraApiController::class, 'saldo']);
        Route::post('/saldo/cairkan', [MitraApiController::class, 'cairkanSaldo']);
        Route::get('/riwayat', [MitraApiController::class, 'riwayat']);
        Route::put('/profil', [MitraApiController::class, 'updateProfil']);
        Route::get('/langganan', [MitraApiController::class, 'langganan']);
        Route::post('/langganan/bayar', [MitraApiController::class, 'bayarLangganan']);
        Route::post('/pendaftaran/bayar', [MitraApiController::class, 'bayarPendaftaran']);
        Route::get('/pembayaran/status', [MitraApiController::class, 'cekStatusPembayaran']);
    });
});
