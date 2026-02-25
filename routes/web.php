<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('index');
})->name('home');


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::post('/applications/{id}/review', [ApplicationController::class, 'addReview'])->name('applications.review');


Route::get('/admin/applications', [AdminController::class, 'index'])->name('admin.applications');
Route::patch('/admin/applications/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.applications.status');
