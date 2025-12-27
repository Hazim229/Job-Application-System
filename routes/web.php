<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AuthController; // Ensure this is imported
use App\Http\Controllers\JobController;

// The Page View
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// The Auth Logic (The "names" here fix your error)
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Fallback
Route::fallback(function () {
    return redirect()->route('home');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

Route::middleware(['auth', 'can:is-recruiter'])->group(function () {
    // Form to create a job (usually in JobController or RecruiterController)
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    
    // Use your RecruiterController for the dashboard
    Route::get('/recruiter/dashboard', [RecruiterController::class, 'dashboard'])->name('recruiter.dashboard');
});