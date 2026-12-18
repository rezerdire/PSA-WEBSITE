<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AnnouncementPhotoController;
use App\Http\Controllers\ChapterPresidentController;
use App\Http\Controllers\CmeActivitiesController;
use App\Http\Controllers\ConventionEvaluationController;
use App\Http\Controllers\ConventionYearController;
use App\Http\Controllers\EventPosterController;
use App\Http\Controllers\EventVideoController;
use App\Http\Controllers\GalleryPhotoDownloadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MembershipFormDownloadController;
use App\Http\Controllers\OrganizationalStructureController;
use App\Http\Controllers\RecentEventsController;
use Illuminate\Support\Facades\Route;

Route::get('/about-us/chapter-presidents', ChapterPresidentController::class)->name('chapter-presidents');
Route::get('/about-us/office-and-board', OrganizationalStructureController::class)->name('office-and-board');
Route::get('/gallery', fn () => view('pages.gallery'))->name('gallery');
Route::get('/gallery/photos/{photo}/download', GalleryPhotoDownloadController::class)->name('gallery.photos.download');
Route::redirect('/Gallery', '/gallery', 301);
Route::get('/recent-events', RecentEventsController::class)->name('recent-events');
Route::get('/cme-activities/{year}', CmeActivitiesController::class)
    ->whereNumber('year')
    ->name('cme-activities.year');
Route::get('/conventions/{year}', ConventionYearController::class)
    ->whereNumber('year')
    ->name('conventions.year');
Route::view('/event-highlights', 'pages.event-highlights')->name('event-highlights.index');
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/announcements/{announcement}/photo/{variant}', AnnouncementPhotoController::class)->name('announcements.photo');
Route::get('/membership-form/download', MembershipFormDownloadController::class)->name('membership-form.download');

Route::get('/', HomeController::class)->name('home');
Route::view('/annual-convention', 'pages.annual-convention', ['convention' => config('convention')])->name('convention.show');
Route::view('/annual-convention/scientific-program', 'pages.scientific-program', ['convention' => config('convention')])->name('convention.program');
Route::get('/annual-convention/evaluation', [ConventionEvaluationController::class, 'show'])->name('convention.evaluation');
Route::post('/annual-convention/evaluation', [ConventionEvaluationController::class, 'check'])->middleware('throttle:5,1')->name('convention.evaluation.check');
Route::get('/midyear-convention/evaluation', [ConventionEvaluationController::class, 'showMidyear'])->name('midyear.evaluation');
Route::post('/midyear-convention/evaluation', [ConventionEvaluationController::class, 'checkMidyear'])->middleware('throttle:5,1')->name('midyear.evaluation.check');
Route::get('/event-videos/{event}/{variant}', EventVideoController::class)->name('events.video');
Route::post('/annual-convention/evaluation/certificate', [ConventionEvaluationController::class, 'certificate'])->middleware('throttle:5,1')->name('convention.evaluation.certificate');
Route::post('/midyear-convention/evaluation/certificate', [ConventionEvaluationController::class, 'certificateMidyear'])->middleware('throttle:5,1')->name('midyear.evaluation.certificate');
Route::get('/event-posters/{event}/{variant}', EventPosterController::class)->name('events.poster');
Route::get('/media/hero-operating-room.mp4', fn () => response()->file(
    public_path('video/hero-operating-room.mp4'),
    ['Content-Type' => 'video/mp4'],
))->name('hero-video');
