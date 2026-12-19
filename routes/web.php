<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CancellationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\CompetitionDetailController;
use App\Http\Controllers\EducationLevelController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizerDashboardController;
use App\Http\Controllers\ParticipantDashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Area Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
Route::get('/lomba/{id}', [CompetitionDetailController::class, 'show'])->name('lomba.detail');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Area Penyelenggara
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:penyelenggara'])
    ->prefix('penyelenggara')
    ->name('penyelenggara.')
    ->group(function () {
        Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');

        // Master Kompetisi / Lomba (M3)
        Route::resource('lomba', CompetitionController::class)
            ->except(['show'])
            ->parameters(['lomba' => 'id']);

        // Master Kategori Lomba (M1)
        Route::resource('kategori', CategoryController::class)
            ->except(['show'])
            ->parameters(['kategori' => 'id']);

        // Master Jenjang Pendidikan (M2)
        Route::resource('jenjang', EducationLevelController::class)
            ->except(['show'])
            ->parameters(['jenjang' => 'id']);

        // Validasi berkas pendaftaran tim (T2)
        Route::get('/validasi', [VerificationController::class, 'index'])->name('validasi.index');
        Route::patch('/validasi/{id}', [VerificationController::class, 'updateStatus'])->name('validasi.update');

        // Penilaian karya (T4) & Laporan Rekapitulasi Query Builder
        Route::get('/submission', [SubmissionController::class, 'organizerIndex'])->name('submission.index');
        Route::patch('/submission/{id}/nilai', [SubmissionController::class, 'grade'])->name('submission.grade');
        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');

        // Manajemen Pengajuan Pembatalan (T5)
        Route::get('/pembatalan', [CancellationController::class, 'organizerIndex'])->name('pembatalan.index');
        Route::patch('/pembatalan/{id}', [CancellationController::class, 'process'])->name('pembatalan.process');
    });

/*
|--------------------------------------------------------------------------
| Area Peserta
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:peserta'])
    ->prefix('peserta')
    ->name('peserta.')
    ->group(function () {
        Route::get('/dashboard', [ParticipantDashboardController::class, 'index'])->name('dashboard');

        // Pendaftaran Tim (T1) & Pembayaran Invoice (T3)
        Route::get('/daftar/{competition_id}', [RegistrationController::class, 'create'])->name('daftar.create');
        Route::post('/daftar', [RegistrationController::class, 'store'])->name('daftar.store');
        Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('pendaftaran.index');
        Route::get('/invoice/{id}', [PaymentController::class, 'show'])->name('invoice.show');
        Route::post('/invoice/{id}/bayar', [PaymentController::class, 'simulasiBayar'])->name('invoice.bayar');

        // Pengumpulan Karya (T4)
        Route::get('/submission', [SubmissionController::class, 'index'])->name('submission.index');
        Route::get('/submission/{registration_id}', [SubmissionController::class, 'create'])->name('submission.create');
        Route::post('/submission/{registration_id}', [SubmissionController::class, 'store'])->name('submission.store');

        // Pengajuan Pembatalan Pendaftaran (T5)
        Route::get('/pembatalan', [CancellationController::class, 'index'])->name('pembatalan.index');
        Route::post('/pembatalan/{registration_id}', [CancellationController::class, 'store'])->name('pembatalan.store');

        // Profil Peserta
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    });

Route::middleware(['auth', 'role:peserta'])
    ->prefix('peserta')
    ->group(function () {
        Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
        Route::post('/bookmarks/{id}/toggle', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
    });
