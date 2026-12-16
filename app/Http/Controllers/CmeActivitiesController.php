<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class CmeActivitiesController extends Controller
{
    public function __invoke(int $year): View
    {
        $years = Event::query()
            ->published()
            ->whereNotNull('event_date')
            ->pluck('event_date')
            ->map(fn (string $date): int => (int) substr($date, 0, 4))
            ->merge([2026, 2027])
            ->unique()
            ->sortDesc()
            ->values();

        $events = Event::query()
            ->published()
            ->whereYear('event_date', $year)
            ->orderByDesc('is_featured')
            ->orderBy('event_date')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.cme-activities', compact('events', 'year', 'years'));
    }
}
