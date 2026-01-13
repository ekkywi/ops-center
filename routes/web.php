<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DockergenController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\PipelinegenController;
use App\Http\Controllers\StackController;

// 1. Redirect halaman awal ke Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// DOCKER GENERATOR
Route::get('/docker-gen', [DockergenController::class, 'dockergenForm'])->name('dockergen.form');
Route::post('/docker-gen', [DockergenController::class, 'dockergenProcess'])->name('dockergen.process');

// PIPELINE GENERATOR
Route::get('/pipeline-gen', [PipelinegenController::class, 'pipelinegenForm'])->name('pipelinegen.form');
Route::post('/pipeline-gen', [PipelinegenController::class, 'generateProcess'])->name('pipelinegen.process');

// GUIDE
Route::get('/guide', [GuideController::class, 'index'])->name('guide.index');

// DOCKER STACK(CRUD)
Route::resource('stacks', StackController::class);
