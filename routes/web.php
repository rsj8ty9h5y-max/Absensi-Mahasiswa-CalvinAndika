<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PertemuanController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\KelasController;       // <-- import KelasController
use App\Http\Controllers\DashboardController;   // <-- import DashboardController (opsional)

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ringkasan:
| - POST pertemuan/{pertemuan}/generate-qr  : generate token QR (dipanggil dari tombol).
| - GET  pertemuan/{pertemuan}/export-csv  : export rekap absensi (CSV).
| - Resource pertemuan: CRUD standar.
| - scan/token/{token}  : PUBLIC URL yang di-embed di QR (akses mahasiswa).
| - scan/{pertemuan}    : halaman internal (opsional) untuk dosen/admin.
|
*/

// 0) Dashboard (letakkan di atas jika mau)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// 1) Generate QR (POST)
Route::post('pertemuan/{pertemuan}/generate-qr', [PertemuanController::class, 'generateQr'])
    ->name('pertemuan.generate_qr');

// 2) ROUTES SCAN (IMPORTANT: token route harus *sebelum* resource pertemuan)
Route::get('scan/token/{token}', [ScanController::class, 'form'])->name('scan.token');   // tampilkan form scan (mahasiswa)
Route::post('scan/token/{token}', [ScanController::class, 'store'])->name('scan.store');  // kirim data absensi (mahasiswa)

// 3) Internal route (opsional) yang menggunakan model binding pertemuan (letakkan *setelah* token)
Route::get('scan/{pertemuan}', [ScanController::class, 'form'])->name('scan.form');

// 4) Resource untuk kelas (pastikan KelasController ada)
Route::resource('kelas', KelasController::class);

// 5) Export rekap absensi (CSV) untuk pertemuan tertentu
Route::get('pertemuan/{pertemuan}/export-csv', [PertemuanController::class, 'exportCsv'])
    ->name('pertemuan.export_csv');

// 6) Resource CRUD untuk pertemuan
Route::resource('pertemuan', PertemuanController::class);

// 7) Home redirect
Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

// 8) Resource lainnya
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('absensi', AbsensiController::class);