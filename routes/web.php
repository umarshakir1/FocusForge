<?php

use App\Http\Controllers\AIController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistractionController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'destroy']);

Route::get('/session/create', [SessionController::class, 'create'])->name('session.create');
Route::post('/session', [SessionController::class, 'store'])->name('session.store');
Route::get('/session/{id}/start', [SessionController::class, 'start'])->name('session.start');
Route::post('/session/{id}/complete', [SessionController::class, 'complete'])->name('session.complete');
Route::get('/session/{id}/debrief', [SessionController::class, 'debrief'])->name('session.debrief');
Route::get('/history', [SessionController::class, 'history'])->name('session.history');

Route::get('/planner', fn() => view('planner', ['subjects' => \App\Models\Subject::all()]))->name('planner');

Route::post('/distraction', [DistractionController::class, 'store'])->name('distraction.store');


Route::get('/ai/debrief/{sessionId}', [AIController::class, 'debrief'])->name('ai.debrief');
Route::post('/ai/weekly-plan', [AIController::class, 'weeklyPlan'])->name('ai.weeklyPlan');
Route::post('/ai/mood/{sessionId}', [AIController::class, 'saveMood'])->name('ai.saveMood');
