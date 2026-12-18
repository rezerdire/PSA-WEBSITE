<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\GalleryPhoto;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $events = Event::query()->published()->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')->get();
        $announcements = Announcement::query()->published()->editorialOrder()->limit(6)->get();
        $galleryPhotos = GalleryPhoto::query()
            ->with(['album', 'category'])
            ->whereHas('album', fn ($query) => $query->published())
            ->inRandomOrder()
            ->limit(9)
            ->get();
        $conventionPosters = collect([
            [
                'label' => 'Midyear Convention '.config('midyear.year'),
                'title' => 'Breaking barriers together.',
                'description' => 'Explore the official midyear program, evaluation portal, and convention materials.',
                'href' => route('conventions.year', ['year' => config('midyear.year')]),
                'mobile_path' => config('midyear.background_image'),
                ...config('midyear.poster'),
            ],
            [
                'label' => 'Annual Convention '.config('convention.year'),
                'title' => 'Beyond the operating room.',
                'description' => 'View the annual convention poster, program, and delegate resources.',
                'href' => route('convention.show'),
                ...config('convention.poster'),
            ],
        ]);

        return view('pages.home', compact('events', 'announcements', 'galleryPhotos', 'conventionPosters'));
    }
}
