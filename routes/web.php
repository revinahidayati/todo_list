<?php

use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\StickyNoteController;
use App\Http\Controllers\Api\SubtaskController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TaskListController;
use App\Http\Controllers\Api\TodayController;
use App\Http\Controllers\Api\UpcomingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('today');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Web routes
    Route::get('/today', function () { return view('today.index'); })->name('today');
    Route::get('/upcoming', function () { return view('upcoming.index'); })->name('upcoming');
    Route::get('/calendar', function () { return view('calendar.index'); })->name('calendar');
    Route::get('/sticky-wall', function () { return view('sticky-wall.index'); })->name('sticky-wall');
    Route::get('/lists', function () { return view('lists.index'); })->name('lists');
    Route::get('/tags', function () { return view('tags.index'); })->name('tags');
    Route::get('/settings', function () { return view('settings.index'); })->name('settings');

    // API routes
    Route::get('/api/today', [TodayController::class, 'index']);
    Route::get('/api/upcoming', [UpcomingController::class, 'index']);
    Route::get('/api/calendar', [CalendarController::class, 'index']);
    Route::get('/api/calendar/day/{date}', [CalendarController::class, 'day']);
    Route::get('/api/search', [SearchController::class, 'search']);

    Route::get('/api/settings/profile', [SettingsController::class, 'profile']);
    Route::put('/api/settings/profile', [SettingsController::class, 'updateProfile']);
    Route::put('/api/settings/password', [SettingsController::class, 'updatePassword']);
    Route::post('/api/settings/profile/photo', [SettingsController::class, 'updatePhoto']);
    Route::delete('/api/settings/profile/photo', [SettingsController::class, 'deletePhoto']);

    Route::apiResource('/api/task-lists', TaskListController::class);
    Route::apiResource('/api/tasks', TaskController::class);
    Route::post('/api/tasks/{task}/toggle-complete', [TaskController::class, 'toggleComplete']);

    Route::get('/api/tasks/{task}/subtasks', [SubtaskController::class, 'index']);
    Route::post('/api/subtasks', [SubtaskController::class, 'store']);
    Route::put('/api/subtasks/{subtask}', [SubtaskController::class, 'update']);
    Route::delete('/api/subtasks/{subtask}', [SubtaskController::class, 'destroy']);
    Route::post('/api/subtasks/{subtask}/toggle-complete', [SubtaskController::class, 'toggleComplete']);

    Route::apiResource('/api/tags', TagController::class);
    Route::apiResource('/api/sticky-notes', StickyNoteController::class);
});

require __DIR__.'/auth.php';
