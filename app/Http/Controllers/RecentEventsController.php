<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class RecentEventsController extends Controller
{
    public function __invoke(): View
    {
        $events = Event::query()
            ->published()
            ->orderByDesc('event_date')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('pages.recent-events', compact('events'));
    }
}
