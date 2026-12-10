<?php

use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Peserta\CertificateController as PesertaCertificateController;
use App\Http\Controllers\Peserta\MyEventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/acara/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/verifikasi-sertifikat/{certificateNo}', CertificateVerificationController::class)->name('certificates.verify');

Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pendaftaran
    Route::post('/acara/{event}/daftar', [RegistrationController::class, 'store'])->name('registrations.store');

    // Unduh sertifikat peserta
    Route::get('/sertifikat/{certificate}/unduh', [PesertaCertificateController::class, 'download'])->name('peserta.certificate.download');

    // Halaman peserta
    Route::prefix('acara-saya')->name('peserta.')->group(function () {
        Route::get('/', [MyEventController::class, 'myEvents'])->name('my-events');
        Route::post('/{registration}/batal', [RegistrationController::class, 'cancel'])->name('cancel');
        Route::get('/{registration}/qr', [MyEventController::class, 'qr'])->name('qr');
    });
});

// Panel panitia & admin
Route::middleware(['auth', 'role:admin,panitia'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/acara', [AdminEventController::class, 'index'])->name('events.index');
    Route::get('/acara/create', [AdminEventController::class, 'create'])->name('events.create');
    Route::post('/acara', [AdminEventController::class, 'store'])->name('events.store');
    Route::get('/acara/{event}/edit', [AdminEventController::class, 'edit'])->name('events.edit');
    Route::put('/acara/{event}', [AdminEventController::class, 'update'])->name('events.update');
    Route::delete('/acara/{event}', [AdminEventController::class, 'destroy'])->name('events.destroy');

    // Presensi
    Route::get('/acara/{event}/presensi', [AdminAttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/acara/{event}/presensi/check-in', [AdminAttendanceController::class, 'checkIn'])->name('attendances.checkIn');
    Route::delete('/acara/{event}/presensi/{attendance}', [AdminAttendanceController::class, 'destroy'])->name('attendances.destroy');

    // Sertifikat
    Route::get('/acara/{event}/sertifikat', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::post('/acara/{event}/sertifikat/terbitkan-semua', [AdminCertificateController::class, 'storeAll'])->name('certificates.storeAll');
    Route::post('/acara/{event}/sertifikat/{registration}', [AdminCertificateController::class, 'store'])->name('certificates.store');
    Route::get('/acara/{event}/sertifikat/{certificate}/unduh', [AdminCertificateController::class, 'download'])->name('certificates.download');

    // Export Excel
    Route::get('/acara/{event}/export', [AdminExportController::class, 'registrations'])->name('events.export');

    // Manajemen pengguna (admin saja)
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/pengguna/{user}/peran', [AdminUserController::class, 'updateRole'])->name('users.updateRole');
    });
});

require __DIR__.'/auth.php';
