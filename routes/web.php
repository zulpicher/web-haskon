<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WhatsAppGatewayController;
use App\Http\Controllers\BukuKasController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

/*Modul Admin Panel Terpusat*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', UserController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        Route::resource('groups', GroupController::class)
            ->except(['show']);
        Route::post('groups/{group}/members', [GroupController::class, 'addMember'])
            ->name('groups.members.add');
        Route::delete('groups/{group}/members/{user}', [GroupController::class, 'removeMember'])
            ->name('groups.members.remove');

        Route::prefix('whatsapp')->name('whatsapp.')->group(function () {
            Route::get('/', [WhatsAppGatewayController::class, 'index'])->name('index');
            Route::get('/status', [WhatsAppGatewayController::class, 'status'])->name('status');
            Route::post('/settings', [WhatsAppGatewayController::class, 'updateSettings'])->name('settings.update');
            Route::post('/test', [WhatsAppGatewayController::class, 'sendTest'])->name('test');
            Route::post('/reconnect', [WhatsAppGatewayController::class, 'reconnect'])->name('reconnect');
            Route::post('/logout', [WhatsAppGatewayController::class, 'logout'])->name('logout');
            Route::delete('/logs', [WhatsAppGatewayController::class, 'clearLogs'])->name('logs.clear');
        });
    });

Route::middleware(['auth', 'verified'])->group(function () {

    /*Company Dashboard*/
    Route::get('/dashboard', [HomeController::class, 'index'])
        ->name('dashboard');

    /*Modul Cash Book - DILINDUNGI MIDDLEWARE 'buku-kas'*/
    Route::middleware(['buku-kas'])
        ->prefix('buku-kas')
        ->name('buku-kas.')
        ->group(function () {
            Route::get('/', [BukuKasController::class, 'index'])
                ->name('dashboard');
            Route::resource('transactions', TransactionController::class)
                ->only(['store', 'update', 'destroy']);
            Route::get('/reports', [ReportController::class, 'index'])
                ->name('reports.index');
            Route::get('/reports/generate', [ReportController::class, 'generate'])
                ->name('reports.generate');
            Route::get('/reports/pdf', [ReportController::class, 'pdf'])
                ->name('reports.pdf');
            Route::get('/reports/excel', [ReportController::class, 'excel'])
                ->name('reports.excel');
        });

    /*Modul Task Management*/
    Route::resource('tasks', TaskController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::post('/tasks/{task}/comments', [TaskCommentController::class, 'store'])->name('tasks.comments.store');
    Route::get('/tasks/comments/{comment}/attachment', [TaskCommentController::class, 'attachment'])->name('tasks.comments.attachment');
    Route::delete('/tasks/comments/{comment}', [TaskCommentController::class, 'destroy'])->name('tasks.comments.destroy');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status.update');

    /*Modul Daily Report*/
    Route::resource('daily-reports', DailyReportController::class)
        ->parameters(['daily-reports' => 'dailyReport'])
        ->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/daily-reports/{dailyReport}/review', [DailyReportController::class, 'toggleReview'])
        ->name('daily-reports.review');
    Route::get('/daily-reports/attachments/{attachment}', [DailyReportController::class, 'showAttachment'])
        ->name('daily-reports.attachments.show');

    /*In-App Notifications*/
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');

});

require __DIR__.'/auth.php';

Route::get('/test-speed', function () {
    return 'Laravel OK';
});

require __DIR__.'/correspondence.php';
