<?php

use App\Http\Controllers\BatchController;
use App\Http\Controllers\courseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\teachercontroller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   
});
Route::resource("/students", StudentController::class);
Route::resource("/teachers", teachercontroller::class);
Route::resource("/enrollments", EnrollmentController::class);
Route::resource("/batches", BatchController::class);
Route::resource("/courses", courseController::class);

require __DIR__.'/auth.php';
