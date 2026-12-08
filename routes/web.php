<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TahunAkademikController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Akademik Inti
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('dosen', DosenController::class)->middleware('role:admin');
    Route::resource('mata-kuliah', MataKuliahController::class);
    Route::resource('jadwal', JadwalController::class);

    // Tahun Akademik (Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('tahun-akademik', TahunAkademikController::class)->except(['show']);
        Route::post('tahun-akademik/{tahunAkademik}/activate', [TahunAkademikController::class, 'activate'])->name('tahun-akademik.activate');
        Route::post('tahun-akademik/{tahunAkademik}/toggle-krs', [TahunAkademikController::class, 'toggleKrs'])->name('tahun-akademik.toggle-krs');
    });

    // KRS (Kartu Rencana Studi)
    Route::get('krs', [KrsController::class, 'index'])->name('krs.index');
    Route::post('krs/tambah', [KrsController::class, 'addCourse'])->name('krs.add-course');
    Route::delete('krs/item/{krsDetail}', [KrsController::class, 'removeCourse'])->name('krs.remove-course');
    Route::post('krs/ajukan', [KrsController::class, 'submit'])->name('krs.submit');
    Route::get('krs/{krs}', [KrsController::class, 'show'])->name('krs.show');
    Route::post('krs/{krs}/approve', [KrsController::class, 'approve'])->name('krs.approve');
    Route::post('krs/{krs}/reject', [KrsController::class, 'reject'])->name('krs.reject');
    Route::get('krs/{krs}/pdf', [KrsController::class, 'exportPdf'])->name('krs.pdf');

    // Presensi Perkuliahan
    Route::resource('presensi', PresensiController::class);

    // Penilaian, KHS & Transkrip
    Route::get('nilai/batch', [NilaiController::class, 'batchForm'])->name('nilai.batch');
    Route::post('nilai/batch', [NilaiController::class, 'batchStore'])->name('nilai.batch-store');
    Route::get('nilai/rekap', [NilaiController::class, 'rekapNilai'])->name('nilai.rekap');
    Route::get('nilai/export/pdf', [NilaiController::class, 'exportPdf'])->name('nilai.export-pdf');
    Route::get('nilai/transkrip/pdf', [NilaiController::class, 'transkripPdf'])->name('nilai.transkrip-pdf');
    Route::resource('nilai', NilaiController::class);

    // Pengumuman Akademik
    Route::resource('pengumuman', PengumumanController::class)->except(['show']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
