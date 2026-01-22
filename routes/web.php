<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ========== PUBLIC ROUTES ==========
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [ExploreController::class, 'index'])->name('explore');

// ========== AUTH ROUTES ==========
// Login Routes - GUNAKAN NAMA YANG SAMA
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login'); // SAMA 'login'

// Register Routes - GUNAKAN NAMA YANG SAMA
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register'); // SAMA 'register'

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== PROTECTED ROUTES (Harus Login) ==========
Route::middleware(['auth'])->group(function () {
    // Loan Routes
    Route::get('/loan', [LoanController::class, 'index'])->name('loan');
    Route::post('/loan', [LoanController::class, 'store'])->name('loan.store');
    Route::post('/loan/{id}/cancel', [LoanController::class, 'cancel'])->name('loan.cancel');
    Route::post('/loan/{id}/return', [LoanController::class, 'return'])->name('loan.return');
     Route::get('/loan/{id}/history', [LoanController::class, 'getHistory'])->name('loan.history');

    
    // Profile & Dashboard
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// ========== ADMIN ROUTES (Harus Admin) ==========
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    
    // Tools Management
    Route::get('/tools', [AdminController::class, 'tools'])->name('tools');
    Route::get('/tools/create', [AdminController::class, 'createTool'])->name('tools.create');
    Route::post('/tools', [AdminController::class, 'storeTool'])->name('tools.store');
    Route::get('/tools/{id}/edit', [AdminController::class, 'editTool'])->name('tools.edit');
    Route::put('/tools/{id}', [AdminController::class, 'updateTool'])->name('tools.update');
    
    // Loans Management
    Route::get('/loans', [AdminController::class, 'loans'])->name('loans');
    Route::post('/loans/{id}/approve', [AdminController::class, 'approveLoan'])->name('loans.approve');
    Route::post('/loans/{id}/reject', [AdminController::class, 'rejectLoan'])->name('loans.reject');

    Route::get('/loans/{id}/history', [AdminController::class, 'getLoanHistory'])->name('loans.history');
    Route::get('/users/{id}/name', [AdminController::class, 'getUserName'])->name('users.name');

    
    // Reports
    Route::get('/reports', function () {
        return view('admin.reports.index');
    })->name('reports');
});

// ========== FALLBACK ROUTE ==========
Route::fallback(function () {
    return view('errors.404');
});