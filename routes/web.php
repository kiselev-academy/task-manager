<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'getTasks'])->name('tasks.get');
    Route::post('/', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::put('/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::post('/{task}/reopen', [TaskController::class, 'reopen'])->name('tasks.reopen');
});
