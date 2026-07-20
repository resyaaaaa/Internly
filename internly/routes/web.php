<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskProgressController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Shared Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route(
            auth()->user()->role === 'supervisor'
                ? 'dashboard.sv'
                : 'dashboard.intern'
        );
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Supervisor Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:supervisor'])->group(function () {
    Route::get('/dashboard/sv', [DashboardController::class, 'supervisor'])->name('dashboard.sv');
    //Tasks
    Route::resource('tasks', TaskController::class);
    //Feedbacks
    Route::resource('feedbacks', FeedbackController::class);
    //Logbooks
    Route::get('/logbooks', [LogbookController::class, 'index'])->name('logbooks.index');
    Route::put('/logbooks/{logbook}', [LogbookController::class, 'update'])->name('logbooks.update');
    Route::delete('/logbooks/{logbook}', [LogbookController::class, 'destroy'])->name('logbooks.destroy');
    //Allowances
    Route::resource('allowances', AllowanceController::class);
    //Task Progress -View only n give feedback
    Route::get('/task-progress', [TaskProgressController::class, 'index'])->name('taskprogress.index');
});

/*
|--------------------------------------------------------------------------
| Intern Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:intern'])->group(function () {
    Route::get('/dashboard/intern', [DashboardController::class, 'intern'])->name('dashboard.intern');
    Route::resource('task-progress', TaskProgressController::class);
    Route::resource('logbooks', LogbookController::class);
    //Route::post('/logbooks', [LogbookController::class, 'submit'])->name('logbooks.submit');

    Route::get('/feedbacks/{feedback}', [FeedbackController::class, 'index'])->name('feedbacks.index');

});

require __DIR__.'/auth.php';
