<?php

return [
    'key' => 'annual-2026',
    'organizer' => 'Philippine Society of Anesthesiologists',
    'year' => '2026',
    'edition' => 'PSA 58th',
    'title' => 'Annual Convention & Post Graduate Course',
    'theme' => 'Beyond the Operating Room: Innovation, Safety, Excellence',
    'background_image' => 'images/backgrounds/annual-convention/photowall.webp',
    'poster' => [
        'path' => 'images/backgrounds/annual-convention/annualposter.webp',
        'alt' => 'Official PSA 58th Annual Convention and Post Graduate Course poster',
        'width' => 1568,
        'height' => 882,
    ],
    'dates' => 'November 25–27, 2026',
    'venue' => 'Marriott Grand Ballroom',
    'location' => 'Pasay City',
    'evaluation_form_url' => env('ANNUAL_CONVENTION_EVALUATION_FORM_URL'),
    'evaluation_responses_csv_url' => env('ANNUAL_CONVENTION_EVALUATION_RESPONSES_CSV_URL'),
    'program_images' => [
        ['path' => 'images/backgrounds/annual-convention/ScientificProgram1.png', 'label' => 'Workshops & forums', 'alt' => 'Convention workshops, forums, and organizing committee', 'width' => 6250, 'height' => 3795],
        ['path' => 'images/backgrounds/annual-convention/ScientificProgram2.png', 'label' => 'Scientific sessions', 'alt' => 'Scientific session schedule for November 25 to 27, 2026', 'width' => 6250, 'height' => 3795],
    ],
    'resources' => [
        ['title' => 'Scientific Program', 'description' => 'View the full lineup of talks and sessions.', 'icon' => 'program', 'route' => 'convention.program'],
        ['title' => 'Poster', 'description' => 'View the official convention poster.', 'image' => 'images/backgrounds/annual-convention/annualposter.webp', 'image_alt' => 'Official PSA 58th Annual Convention and Post Graduate Course poster', 'image_width' => 1920, 'image_height' => 1080],
        ['title' => 'Booth Checker', 'description' => 'Check the booths you have visited.', 'icon' => 'booth', 'url' => 'https://www.psa-inc.org/booth-checker'],
    ],
];
