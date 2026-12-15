<?php

return [
    'disk' => env('GALLERY_DISK', 'public'),
    'import_disk' => env('GALLERY_IMPORT_DISK', 'local'),
    'import_path' => env('GALLERY_IMPORT_PATH', 'gallery-import'),
    'originals_path' => env('GALLERY_ORIGINALS_PATH', 'gallery/originals'),
    'variants_path' => env('GALLERY_VARIANTS_PATH', 'gallery/variants'),
    'thumbnail_width' => 480,
    'display_width' => 1600,
    'variant_memory_limit' => env('GALLERY_VARIANT_MEMORY_LIMIT', '512M'),
    'allowed_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
];
