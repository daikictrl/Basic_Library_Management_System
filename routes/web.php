<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowRecordController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Categories
Route::resource('categories', CategoryController::class);

// Books
Route::get('/books/search', [BookController::class, 'search'])->name('books.search');
Route::resource('books', BookController::class);

// Members
Route::resource('members', MemberController::class);

// Borrow Records
Route::resource('borrow-records', BorrowRecordController::class);
Route::get('/borrow-records/{borrowRecord}/return', [BorrowRecordController::class, 'return'])->name('borrow-records.return');
Route::post('/borrow-records/{borrowRecord}/process-return', [BorrowRecordController::class, 'processReturn'])->name('borrow-records.process-return');
Route::get('/active-loans', [BorrowRecordController::class, 'activeLoans'])->name('active-loans');
Route::get('/overdue-loans', [BorrowRecordController::class, 'overdue'])->name('overdue-loans');
