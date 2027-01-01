<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProjectsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/consultation', [ConsultationController::class, 'send'])->middleware('throttle:5,1')->name('consultation.send');
Route::post('/message-send', [MessageController::class, 'send'])->middleware('throttle:5,1')->name('message.send');

Route::get('/projects', [ProjectsController::class, 'index'])->name('projects');
Route::get('/project/{id}', [ProjectsController::class, 'show'])->name('project.details');