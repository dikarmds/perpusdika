<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

// Redirect root to the public catalog for guests and dashboard for members
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('catalog');
});

// ===== PUBLIC ROUTES (AUTHENTICATION) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== PUBLIC CATALOG =====
Route::get('/katalog', [BookController::class, 'catalog'])->name('catalog');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/books/{book}/pdf', [BookController::class, 'viewPDF'])->name('books.pdf');
Route::post('/books/{book}/reading-progress', [BookController::class, 'updateReadingProgress'])
    ->name('books.update-reading-progress');

// ===== AUTHENTICATED ROUTES =====
Route::middleware('auth')->group(function () {
    // Dashboard (dynamic for admin and student)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ===== BOOKS & READING =====
    Route::get('/books', [BookController::class, 'index'])->name('books.index');

    // Comments on books
    Route::post('/books/{book}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');

    // ===== LOANS MANAGEMENT =====
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/books/{book}/borrow', [LoanController::class, 'borrow'])->name('loans.borrow');
    Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
    Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
    Route::post('/loans/{loan}/extend', [LoanController::class, 'extend'])->name('loans.extend');

    // ===== FINES MANAGEMENT =====
    Route::get('/fines', [FineController::class, 'userFines'])->name('fines.user');
    Route::get('/fines/{fine}', [FineController::class, 'payment'])->name('fines.payment');
    Route::post('/fines/{fine}/pay', [FineController::class, 'processPayment'])->name('fines.pay');

    // ===== ADMIN ROUTES =====
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Book Management
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

        // User Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{user}/toggle-member', [AdminUserController::class, 'toggleMember'])
            ->name('users.toggle-member');

        // Loan Management
        Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::get('/loans/return', [LoanController::class, 'returnForm'])->name('loans.return-form');
        Route::post('/loans/{loan}/lost', [LoanController::class, 'markLost'])->name('loans.lost');

        // Fine Management
        Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
        Route::post('/fines/{fine}/mark-paid', [FineController::class, 'markAsPaid'])->name('fines.mark-paid');
        Route::post('/fines/{fine}/waive', [FineController::class, 'waive'])->name('fines.waive');
    });
});

