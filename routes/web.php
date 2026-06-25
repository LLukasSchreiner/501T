<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\EpicController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DeadlineController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
    
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Projects
    Route::resource('projects', ProjectController::class);
    
    // Tasks (nested under projects)
    Route::resource('projects.tasks', TaskController::class)->shallow();
    
    // Sprints (nested under projects)
    Route::resource('projects.sprints', SprintController::class)->shallow();
    
    // Epics (nested under projects)
    Route::resource('projects.epics', EpicController::class)->shallow();
    
    // Courses
    Route::resource('courses', CourseController::class);
    
    // Deadlines
    Route::resource('deadlines', DeadlineController::class);
});

require __DIR__.'/auth.php';