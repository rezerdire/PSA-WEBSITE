<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ConventionYearController extends Controller
{
    public function __invoke(int $year): View
    {
        $annualConvention = config('convention');
        $midyearConvention = config('midyear');
        $hasAnnualDetails = (int) $annualConvention['year'] === $year;
        $hasMidyearDetails = (int) $midyearConvention['year'] === $year;

        return view('pages.conventions-year', [
            'year' => $year,
            'years' => collect([$year, (int) $annualConvention['year']])->unique()->sortDesc()->values(),
            'midyear' => [
                'title' => $hasMidyearDetails ? $midyearConvention['title'].' '.$midyearConvention['year'] : 'Midyear Convention '.$year,
                'description' => $hasMidyearDetails ? $midyearConvention['theme'] : 'Midyear Convention details, registration, and program materials will appear here when published.',
                'dates' => $hasMidyearDetails ? $midyearConvention['dates'] : null,
                'venue' => $hasMidyearDetails ? $midyearConvention['venue'] : null,
                'location' => $hasMidyearDetails ? $midyearConvention['location'] : null,
                'poster' => $hasMidyearDetails ? $midyearConvention['poster'] : null,
                'status' => $hasMidyearDetails ? 'Registration and evaluation details available' : 'Information coming soon',
                'route' => $hasMidyearDetails ? route('midyear.evaluation') : null,
            ],
            'annual' => [
                'title' => $hasAnnualDetails ? $annualConvention['edition'].' '.$annualConvention['title'].' '.$annualConvention['year'] : 'Annual Convention '.$year,
                'description' => $hasAnnualDetails ? $annualConvention['theme'] : 'Annual Convention details, registration, and program materials will appear here when published.',
                'dates' => $hasAnnualDetails ? $annualConvention['dates'] : null,
                'venue' => $hasAnnualDetails ? $annualConvention['venue'] : null,
                'location' => $hasAnnualDetails ? $annualConvention['location'] : null,
                'poster' => $hasAnnualDetails ? $annualConvention['poster'] : null,
                'route' => $hasAnnualDetails ? route('convention.show') : null,
            ],
        ]);
    }
}
