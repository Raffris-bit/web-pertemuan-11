<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpustakaanController;
use App\Http\Controllers\KategoriController;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Home route
Route::get('/', function () {
    return view('home');
})->name('home');

// Specific routes for Buku (must be before the resource route)
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');

// Custom route untuk filter kategori
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
    ->name('buku.kategori');

// Resource route untuk Buku
Route::resource('buku', BukuController::class);

// Resource route untuk Anggota (akan dibuat nanti)
Route::resource('anggota', AnggotaController::class);
