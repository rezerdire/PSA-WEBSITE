<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $events = Event::query()->published()->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')->get();

        return view('pages.home', compact('events'));
    }
}
