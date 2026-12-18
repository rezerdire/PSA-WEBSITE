<?php

return [
    'sync' => [
        'member_fields' => [
            'first_name', 'middle_name', 'last_name', 'suffix', 'prc_license_no',
            'prc_license_expires_at', 'professional_title', 'specialty', 'official_email',
            'phone', 'mobile', 'address_line_1', 'address_line_2', 'city', 'province',
            'postal_code', 'country', 'membership_status', 'fellow_details', 'cme_units',
            'balance', 'source_old_id', 'source_status', 'source_computed',
        ],
        'import_headers' => [
            'member_id_no', 'first_name', 'middle_name', 'last_name', 'suffix',
            'prc_license_no', 'prc_license_expires_at', 'professional_title', 'specialty',
            'official_email', 'phone', 'mobile', 'address_line_1', 'address_line_2',
            'city', 'province', 'postal_code', 'country', 'chapter_legacy_key',
            'membership_type_legacy_key', 'membership_status', 'fellow_details',
            'cme_units', 'balance', 'source_old_id', 'source_status', 'source_computed',
            'hospital_legacy_identity_key', 'hospital_name', 'hospital_department',
            'hospital_position', 'hospital_address',
        ],
        'excluded_headers' => ['tin', 'sss', 'gsis', 'password', 'password_hash'],
    ],
];
