<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;

Route::get('/login', function () {
    return view('login'); // Blade page
})->name('login');

Route::middleware(['auth'])->group(function () {
Route::get('/show/data',[UserController::class, 'index'])->name('user.data');
Route::post('/user/create', [UserController::class, 'store'])->name('user.create');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'delete'])->name('user.delete');
});
Route::post('/user', [UserController::class, 'login'])->name('user.login');


Route::get('/', function () {
    return view('attendanceScanner'); // Blade page
});

Route::get('/attendance/scan', [AttendanceController::class, 'scan']); // API endpoint

