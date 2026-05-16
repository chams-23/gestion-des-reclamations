<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);

    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/complaints', [ComplaintController::class, 'index']);
    Route::get('/complaints/{complaint}', [ComplaintController::class, 'show']);
    Route::get('/complaints/{complaint}/comments', [CommentController::class, 'index']);

    Route::middleware('role:client')->group(function () {
        Route::post('/complaints', [ComplaintController::class, 'store']);
    });

    Route::put('/complaints/{complaint}', [ComplaintController::class, 'update']);

    Route::middleware('role:admin')->group(function () {
        Route::delete('/complaints/{complaint}', [ComplaintController::class, 'destroy']);
        Route::put('/complaints/{complaint}/assign', [ComplaintController::class, 'assign']);

        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        Route::get('/users', [UserController::class, 'index']);
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole']);
    });

    Route::middleware('role:admin,agent')->group(function () {
        Route::put('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus']);
        Route::post('/complaints/{complaint}/comments', [CommentController::class, 'store']);

        Route::get('/reports/by-period', [ReportController::class, 'byPeriod']);
        Route::get('/reports/by-status', [ReportController::class, 'byStatus']);
        Route::get('/reports/by-category', [ReportController::class, 'byCategory']);
        Route::get('/reports/agent-performance', [ReportController::class, 'agentPerformance']);
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf']);
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel']);
    });
});
