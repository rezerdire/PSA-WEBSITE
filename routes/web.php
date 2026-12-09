<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::get('/media/hero-operating-room.mp4', fn () => response()->file(
    public_path('video/hero-operating-room.mp4'),
    ['Content-Type' => 'video/mp4'],
))->name('hero-video');
