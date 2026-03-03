<?php

use App\Http\Controllers\HabitCompletionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PendingHabitsController;
use App\Http\Controllers\ScheduleHabitController;
use App\Http\Controllers\UserController;
use App\Mail\HabitActivityMail;
use App\Models\StatusLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', [UserController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('/habits', [HabitController::class, 'index'])->name('habits.index');
    Route::post('/habits', [HabitController::class, 'store'])->name('habits.store');
    Route::put('/habits/{habit}', [HabitController::class, 'update'])->name('habits.update');
    Route::delete('/habits/{habit}', [HabitController::class, 'destroy'])->name('habits.destroy');

    Route::get('/habits/{id}', [HabitController::class, 'show'])->name('habits.show');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{habit}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{habit}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/complete-habits', [HabitCompletionController::class, 'index'])->name('habits.complete.index');
    Route::post('/habits/{habit}/complete', [HabitCompletionController::class, 'store'])->name('habits.complete');

    Route::get('/schedule-habits', [ScheduleHabitController::class, 'index'])->name('habits.schedule.index');
    Route::post('/schedule-habits', [ScheduleHabitController::class, 'store'])->name('habits.schedule.store');
    Route::put('/schedule-habits/{habit}', [ScheduleHabitController::class, 'update'])->name('habits.schedule.update');
    Route::delete('/schedule-habits/{habit}', [ScheduleHabitController::class, 'destroy'])->name('habits.schedule.destroy');


    Route::get('/pending-habits', [PendingHabitsController::class, 'index'])->name('habits.pending.index');
    Route::post('/pending-habits', [PendingHabitsController::class, 'completeTask'])->name('habits.pending.complete');

    Route::get('/missed-habits', [PendingHabitsController::class, 'missedTask'])->name('habits.missed.index');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('habits.notification.index');
    Route::post('/notifications', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

require __DIR__ . '/settings.php';
