<?php

use App\Http\Controllers\ChapterPresidentController;
use App\Http\Controllers\ConventionEvaluationController;
use App\Http\Controllers\EventPosterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfficerProfileCvController;
use App\Http\Controllers\OrganizationalStructureController;
use Illuminate\Support\Facades\Route;

Route::get('/about-us/officers/{profile}/cv', OfficerProfileCvController::class)->name('officers.cv');
Route::get('/about-us/chapter-presidents', ChapterPresidentController::class)->name('chapter-presidents');
Route::get('/about-us/office-and-board', OrganizationalStructureController::class)->name('office-and-board');

Route::get('/', HomeController::class)->name('home');
Route::view('/annual-convention', 'pages.annual-convention', ['convention' => config('convention')])->name('convention.show');
Route::view('/annual-convention/scientific-program', 'pages.scientific-program', ['convention' => config('convention')])->name('convention.program');
Route::get('/annual-convention/evaluation', [ConventionEvaluationController::class, 'show'])->name('convention.evaluation');
Route::post('/annual-convention/evaluation', [ConventionEvaluationController::class, 'check'])->middleware('throttle:5,1')->name('convention.evaluation.check');
Route::post('/annual-convention/evaluation/certificate', [ConventionEvaluationController::class, 'certificate'])->middleware('throttle:5,1')->name('convention.evaluation.certificate');
Route::get('/event-posters/{event}/{variant}', EventPosterController::class)->name('events.poster');
Route::get('/media/hero-operating-room.mp4', fn () => response()->file(
    public_path('video/hero-operating-room.mp4'),
    ['Content-Type' => 'video/mp4'],
))->name('hero-video');
