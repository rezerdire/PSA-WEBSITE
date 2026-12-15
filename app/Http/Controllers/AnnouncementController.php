<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->published()
            ->editorialOrder()
            ->paginate(12);

        return view('pages.announcements.index', compact('announcements'));
    }

    public function show(Request $request, Announcement $announcement): View
    {
        abort_unless($request->user() || $announcement->newQuery()->whereKey($announcement->getKey())->published()->exists(), 404);

        $related = Announcement::query()
            ->published()
            ->whereKeyNot($announcement->getKey())
            ->editorialOrder()
            ->limit(3)
            ->get();

        return view('pages.announcements.show', compact('announcement', 'related'));
    }
}
