<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalsController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/goals', [GoalsController::class, 'index']);
Route::get('/goals_add', [GoalsController::class, 'create'])->name('create.goals');
Route::post('/goals_add', [GoalsController::class, 'store'])->name('add.goals');
Route::get('/goals/edit/{id}', [GoalsController::class, 'edit'])->name('edit.goals');
Route::post('/goals/edit/{id}', [GoalsController::class, 'update'])->name('update.goals');
Route::get('/goals/delete/{id}', [GoalsController::class, 'destroy'])->name('delete.goals');
Route::post('/goals/{id}/checkin', [GoalsController::class, 'checkIn'])->name('goals.checkin');
Route::post('/goals/{id}/uncheckin', [GoalsController::class, 'unCheckIn'])->name('goals.uncheckin');
Route::post('/goals/{id}/complete', [GoalsController::class, 'complete'])->name('goals.complete');
Route::get('/goals-done', [GoalsController::class, 'doneList'])->name('goals.done');
