<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\CategoryController;        
use App\Http\Controllers\BorrowingController;   
use App\Http\Controllers\dashboardAdminController;
use Illuminate\Support\Facades\Route;

Route::controller(FrontController::class)->group(function () {
    Route::get('/', 'index')->name('front.index');
    Route::get('/all-books', 'allBooks')->name('front.all-books');
    Route::get('/detail-book/{id}', 'detailBook')->name('book.detail.front');
    Route::post('/borrow-book/{id}', 'borrowBook')->name('book.borrow.front');
});



// Dashboard Admin
Route::middleware('auth')->controller(dashboardAdminController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashboard');
});

// Category
Route::middleware('auth')->controller(CategoryController::class)->group(function() {
    Route::get('/categories', 'index')->name('categories'); //ambil data pake get
    Route::post('/categories/store', 'store')->name('categories.store'); //buat data pake post
    Route::put('/categories/update/{id}', 'update')->name('categories.update/{id}'); //update data pake put
    Route::delete('/categories/destroy/{id}', 'destroy')->name('categories.destroy/{id}'); //hapus data pake delete
});

// Book
Route::middleware('auth')->controller(BookController::class)->group(function() {
    Route::get('/book/index', 'index')->name('admin.book.index'); //ambil data pake get
    Route::get('/book/create', 'create')->name('admin.book.create'); //nampilin halaman doang makanya pake get
    Route::post('/book/upload', 'upload')->name('admin.book.upload'); 
    Route::get('/book/detail/{id}', 'detail')->name('admin.book.detail'); 
    Route::get('/book/edit/{id}', 'edit')->name('admin.book.edit'); 
    Route::put('/book/update/{id}', 'update')->name('admin.book.update'); 
    Route::delete('/book/delete/{id}', 'delete')->name('admin.book.delete'); 
});

// Borrowing                
Route::middleware('auth')->controller(BorrowingController::class)->group(function() {
   Route::get('/borrowings', 'index')->name('admin.borrowings');
   Route::put('/borrowing/{id}/status', 'updateStatus')->name('admin.borrowing.update');
});

require __DIR__.'/auth.php';
