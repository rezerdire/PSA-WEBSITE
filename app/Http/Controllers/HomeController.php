<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $events = Event::query()->published()->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')->get();
        $announcements = Announcement::query()->published()->editorialOrder()->limit(6)->get();
        $galleryPhotos = GalleryPhoto::query()
            ->with('album')
            ->whereHas('album', fn ($query) => $query->published())
            ->inRandomOrder()
            ->limit(9)
            ->get();
        $exploreCover = GalleryAlbum::query()
            ->published()
            ->whereHas('coverPhoto')
            ->with('coverPhoto')
            ->inRandomOrder()
            ->first()
            ?->coverPhoto;

        return view('pages.home', compact('events', 'announcements', 'galleryPhotos', 'exploreCover'));
    }
}
