<?php

use App\Http\Controllers\CorrespondenceController;
use App\Http\Controllers\LetterTemplateController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('correspondence')->name('correspondence.')->group(function () {
    // Correspondence Register & Number Generator
    Route::get('/', [CorrespondenceController::class, 'index'])->name('index');
    Route::post('/', [CorrespondenceController::class, 'store'])->name('store');
    Route::put('/{correspondence}', [CorrespondenceController::class, 'update'])->name('update');
    Route::patch('/{correspondence}/void', [CorrespondenceController::class, 'void'])->name('void');
    Route::get('/{correspondence}/templates/{template}/download', [CorrespondenceController::class, 'downloadFilledTemplate'])
        ->name('templates.prefill');

    // Sample Letter Templates
    Route::get('/templates', [LetterTemplateController::class, 'index'])->name('templates.index');
    Route::post('/templates', [LetterTemplateController::class, 'store'])->name('templates.store');
    Route::get('/templates/{template}/download', [LetterTemplateController::class, 'download'])->name('templates.download');
    Route::delete('/templates/{template}', [LetterTemplateController::class, 'destroy'])->name('templates.destroy');

    // Master Projects & Contractors (Admin Only enforced in controller)
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::patch('/projects/{project}/toggle-status', [ProjectController::class, 'toggleStatus'])->name('projects.toggle-status');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});
