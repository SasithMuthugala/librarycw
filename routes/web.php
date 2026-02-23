<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;



Route::get('/', function () {
    return view('home');
})->name('home');



Route::get('/dashboard', [DashboardController::class,'index'])
    ->middleware(['auth'])
    ->name('dashboard');



Route::resource('books', BookController::class)
    ->middleware(['auth']);



Route::resource('members', MemberController::class)
    ->middleware(['auth']);



Route::get('loans/overdue', [LoanController::class,'overdue'])
    ->name('loans.overdue')
    ->middleware(['auth']);

Route::resource('loans', LoanController::class)
    ->middleware(['auth']);

Route::put('loans/{loan}/return', [LoanController::class,'return'])
    ->name('loans.return')
    ->middleware(['auth']);



Route::get('/reports', [ReportController::class,'index'])
    ->name('reports.index')
    ->middleware(['auth']);



require __DIR__.'/auth.php';
