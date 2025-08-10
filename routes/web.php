<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

// Dashboard Analitik Sentimen
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Halaman Statistik
Route::get('/statistik', function () {
    return view('statistik');
})->name('statistik');

// Halaman Word Cloud
Route::get('/wordcloud', function () {
    return view('wordcloud');
})->name('wordcloud');

// Halaman Pendaftaran Pelamar
Route::get('/pendaftaran-pelamar', function () {
    return view('pendaftaran-pelamar');
})->name('pendaftaran-pelamar');

// Halaman Rekomendasi Pekerjaan
Route::get('/rekomendasi-pekerjaan', function () {
    return view('rekomendasi-pekerjaan');
})->name('rekomendasi-pekerjaan');

// Halaman Tentang
Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

// Halaman Welcome (Landing Page)
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Halaman Manajemen
Route::get('/data-pelamar', function () {
    return view('data-pelamar');
})->name('data-pelamar');

Route::get('/manajemen-perusahaan', function () {
    return view('manajemen.perusahaan');
})->name('manajemen-perusahaan');

Route::get('/manajemen-lowongan', function () {
    return view('manajemen.lowongan');
})->name('manajemen-lowongan');

// Halaman Pengaturan
Route::get('/pengaturan-akun', function () {
    return view('pengaturan.akun');
})->name('pengaturan-akun');

Route::get('/pengaturan-email', function () {
    return view('pengaturan.email');
})->name('pengaturan-email');

Route::get('/pengaturan-qr', function () {
    return view('pengaturan.qr');
})->name('pengaturan-qr');

// TODO: Tambahkan route untuk API data sentimen
// TODO: Tambahkan route untuk WebSocket endpoint
// TODO: Tambahkan route untuk export data
