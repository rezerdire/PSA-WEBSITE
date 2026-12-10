<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\EventPosterController;
use App\Http\Controllers\HomeController;
use App\Livewire\Admin\Events\ManageEvents;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::view('/annual-convention', 'pages.annual-convention', ['convention' => config('convention')])->name('convention.show');
Route::view('/annual-convention/scientific-program', 'pages.scientific-program', ['convention' => config('convention')])->name('convention.program');
Route::get('/event-posters/{event}/{variant}', EventPosterController::class)->name('events.poster');
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->middleware('auth')->name('admin.logout');
Route::view('/admin', 'pages.admin.dashboard')->middleware(['auth', 'can:viewAny,'.Event::class])->name('admin.dashboard');
Route::get('/admin/events', ManageEvents::class)->middleware(['auth', 'can:viewAny,'.Event::class])->name('admin.events.index');
Route::get('/media/hero-operating-room.mp4', fn () => response()->file(
    public_path('video/hero-operating-room.mp4'),
    ['Content-Type' => 'video/mp4'],
))->name('hero-video');
