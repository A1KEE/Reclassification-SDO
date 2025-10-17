<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HiringController;

// STEP 1: Personal Information
Route::get('/', [HiringController::class, 'personalInfo'])->name('step1');
Route::post('/personal-info', [HiringController::class, 'storePersonalInfo'])->name('step1.post');

// STEP 2: Education + PDF Screening
Route::get('/education', [HiringController::class, 'education'])->name('step2');
Route::post('/education', [HiringController::class, 'checkEducation'])->name('step2.post');

// STEP 3: Experience (placeholder)
Route::get('/experience', [HiringController::class, 'experience'])->name('step3');
Route::post('/experience', [HiringController::class, 'storeExperience'])->name('step3.post');
