<?php

return [
    'key' => 'midyear-2026',
    'organizer' => 'Philippine Society of Anesthesiologists',
    'year' => '2026',
    'edition' => 'PSA',
    'title' => 'Midyear Convention',
    'theme' => 'Breaking Barriers: Advancing Anesthesia in a Resource-Limited Environment',
    'dates' => 'May 14 to 16, 2026',
    'venue' => 'KCC Events & Convention Center',
    'location' => 'General Santos City',
    'background_image' => 'images/backgrounds/midyear-convention/poster.jpg',
    'poster' => [
        'path' => 'images/backgrounds/midyear-convention/poster.jpg',
        'alt' => 'PSA Midyear Convention 2026 poster',
        'width' => 0,
        'height' => 0,
    ],
    'evaluation_form_url' => env('MIDYEAR_CONVENTION_EVALUATION_FORM_URL'),
    'evaluation_responses_csv_url' => env('MIDYEAR_CONVENTION_EVALUATION_RESPONSES_CSV_URL'),
    'cpd_units' => 6,
    'accreditation_number' => 'MED-2012-001-11788',
    'cpd_reference_number' => 'A260000117',
    'certificate_template' => 'midyear_certificate_background.jpg',
    'certificate_filename' => 'midyear-convention-certificate.pdf',
];
