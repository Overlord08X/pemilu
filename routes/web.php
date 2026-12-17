<?php

use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\Auth\StaffLoginController;
use App\Http\Controllers\Auth\VoterLoginController;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\PublicResultsController;
use App\Http\Controllers\Superadmin\AdminController;
use App\Http\Controllers\Superadmin\AuditLogController;
use App\Http\Controllers\Superadmin\ElectionSettingController;
use App\Http\Controllers\Superadmin\ReportController;
use App\Http\Controllers\VoteController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', [VoterLoginController::class, 'show'])->name('home');

Route::get('/login', fn () => redirect()->route('home'))->name('login');

Route::withoutMiddleware([
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    ValidateCsrfToken::class,
])->group(function () {
    Route::get('/dashboard', PublicResultsController::class)->name('public.dashboard');
    Route::get('/dashboard/statistik', [PublicResultsController::class, 'stats'])->name('public.dashboard.stats');
});

Route::middleware('guest')->group(function () {
    Route::post('/login', [VoterLoginController::class, 'login'])
        ->middleware('throttle:voter-login')
        ->name('login.attempt');

    Route::get('/admin/login', [StaffLoginController::class, 'show'])->name('staff.login');
    Route::post('/admin/login', [StaffLoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('staff.login.attempt');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/vote', [VoteController::class, 'index'])->name('vote.index');
    Route::post('/vote', [VoteController::class, 'store'])->name('vote.store');
    Route::get('/vote/selesai', [VoteController::class, 'done'])->name('vote.done');
});

Route::middleware('auth')->get('/hasil', ResultsController::class)->name('results');

Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistik', [DashboardController::class, 'stats'])->name('dashboard.stats');
    Route::post('/konfirmasi-hasil', [DashboardController::class, 'confirmResults'])->name('results.confirm');
    Route::delete('/konfirmasi-hasil', [DashboardController::class, 'unconfirmResults'])->name('results.unconfirm');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/tampilan', [SiteSettingController::class, 'edit'])->name('site.edit');
    Route::put('/tampilan', [SiteSettingController::class, 'update'])->name('site.update');

    Route::resource('candidates', CandidateController::class)->except('show');

    Route::get('/voters', [VoterController::class, 'index'])->name('voters.index');
    Route::get('/voters/create', [VoterController::class, 'create'])->name('voters.create');
    Route::post('/voters', [VoterController::class, 'store'])->name('voters.store');
    Route::get('/voters/{voter}/edit', [VoterController::class, 'edit'])->name('voters.edit');
    Route::put('/voters/{voter}', [VoterController::class, 'update'])->name('voters.update');
    Route::delete('/voters/all', [VoterController::class, 'destroyAll'])->name('voters.destroy-all');
    Route::delete('/voters/selected', [VoterController::class, 'destroySelected'])->name('voters.destroy-selected');
    Route::delete('/voters/{voter}', [VoterController::class, 'destroy'])->name('voters.destroy');
    Route::get('/voters/import', [VoterController::class, 'importForm'])->name('voters.import');
    Route::post('/voters/import', [VoterController::class, 'import'])->name('voters.import.store');
    Route::get('/voters/export', [VoterController::class, 'export'])->name('voters.export');
    Route::get('/voters/export-xlsx', [VoterController::class, 'exportXlsx'])->name('voters.export-xlsx');
    Route::post('/voters/send-all', [VoterController::class, 'sendAllTokens'])->name('voters.send-all-tokens');
    Route::post('/voters/send-selected', [VoterController::class, 'sendSelectedTokens'])->name('voters.send-selected-tokens');
    Route::post('/voters/{voter}/send-token', [VoterController::class, 'sendToken'])->name('voters.send-token');
    Route::patch('/voters/{voter}/reset', [VoterController::class, 'resetStatus'])
        ->middleware('role:superadmin')
        ->name('voters.reset');
});

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::resource('admins', AdminController::class)->except('show');
    Route::patch('/admins/{admin}/reset-password', [AdminController::class, 'resetPassword'])->name('admins.reset-password');

    Route::get('/pengaturan', [ElectionSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [ElectionSettingController::class, 'update'])->name('settings.update');
    Route::post('/pemilihan', [ElectionSettingController::class, 'store'])->name('elections.store');
    Route::patch('/pemilihan/{election}/aktifkan', [ElectionSettingController::class, 'activate'])->name('elections.activate');
    Route::patch('/pemilihan/{election}/akhiri', [ElectionSettingController::class, 'endNow'])->name('elections.end');
    Route::patch('/pemilihan/{election}/nonaktifkan', [ElectionSettingController::class, 'deactivate'])->name('elections.deactivate');
    Route::delete('/pemilihan/{election}', [ElectionSettingController::class, 'destroy'])->name('elections.destroy');
    Route::post('/reset-data', [ElectionSettingController::class, 'resetData'])->name('reset');

    Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('report.index');
    Route::get('/laporan/csv', [ReportController::class, 'csv'])->name('report.csv');
});
