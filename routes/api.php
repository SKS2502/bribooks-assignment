<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
    Route::get('/profile', [AuthController::class, 'profile'])->middleware('auth:api');
});

Route::group(['middleware' => 'auth:api'], function () {
    Route::apiResource('books', \App\Http\Controllers\BookController::class);
    Route::apiResource('books.chapters', \App\Http\Controllers\ChapterController::class)->shallow();
    Route::apiResource('chapters.pages', \App\Http\Controllers\PageController::class)->shallow();

    Route::post('books/{book}/versions', [\App\Http\Controllers\VersionController::class, 'store']);
    Route::get('books/{book}/versions', [\App\Http\Controllers\VersionController::class, 'index']);
    Route::get('books/{book}/versions/{versionId}', [\App\Http\Controllers\VersionController::class, 'show']);

    Route::post('books/{book}/submit', [\App\Http\Controllers\WorkflowController::class, 'submit']);
    Route::post('books/{book}/approve', [\App\Http\Controllers\WorkflowController::class, 'approve']);
    Route::post('books/{book}/reject', [\App\Http\Controllers\WorkflowController::class, 'reject']);
    Route::post('books/{book}/publish', [\App\Http\Controllers\WorkflowController::class, 'publish']);

    Route::post('books/{book}/upload', [\App\Http\Controllers\BookUploadController::class, 'upload']);

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index']);
});
