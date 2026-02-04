<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    // dashboard admin
    Route::get('/admin', [DashboardController::class, 'admin']);

    // =========================
    // CRUD MASTER DATA
    // =========================
    Route::resource('/admin/users', UserController::class);
    Route::resource('/admin/categories', CategoryController::class);
    Route::resource('/admin/tools', ToolController::class);

    // =========================
    // CRUD PEMINJAMAN (ADMIN)
    // =========================
    Route::get('/admin/loans', [AdminLoanController::class, 'index']);
    Route::get('/admin/loans/{loan}', [AdminLoanController::class, 'show']);
    Route::get('/admin/loans/{loan}/edit', [AdminLoanController::class, 'edit']);
    Route::put('/admin/loans/{loan}', [AdminLoanController::class, 'update']);
    Route::delete('/admin/loans/{loan}', [AdminLoanController::class, 'destroy']);
    Route::post('/admin/loans/{loan}/approve', [AdminLoanController::class, 'approve']);
});


/*
|--------------------------------------------------------------------------
| PEMINJAM
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:peminjam'])->group(function () {

    // admin approve
    Route::post('/admin/loans/{loan}/approve', 
        [AdminLoanController::class, 'approve']
    );

    // redirect dashboard
    Route::get('/peminjam', [DashboardController::class, 'peminjam']);

    // dashboard + pinjam alat
    Route::get('/loans', [LoanController::class, 'index']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::post('/loans/{loan}/return', [LoanController::class, 'return']);
});


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])->group(function () {

    // dashboard petugas
    Route::get('/petugas', [DashboardController::class, 'petugas']);

    // loan (petugas)
    Route::get('/petugas/loans', [LoanController::class, 'petugasIndex']);
    Route::post('/loans/{loan}/approve', [LoanController::class, 'approve']);
    Route::get('/petugas/laporan', [ReportController::class, 'index']);
    Route::get('/petugas/laporan/cetak', [ReportController::class, 'cetak']);
});
