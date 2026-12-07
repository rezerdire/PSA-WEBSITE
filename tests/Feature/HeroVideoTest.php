<?php

test('the cinematic video supports byte range requests', function () {
    $size = filesize(public_path('video/hero-operating-room.mp4'));

    $this->withHeader('Range', 'bytes=0-1023')
        ->get(route('hero-video'))
        ->assertStatus(206)
        ->assertHeader('Accept-Ranges', 'bytes')
        ->assertHeader('Content-Range', "bytes 0-1023/{$size}")
        ->assertHeader('Content-Length', '1024');
});
