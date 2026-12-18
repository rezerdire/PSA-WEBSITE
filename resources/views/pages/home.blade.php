<x-layouts.app :featured-event="$events->first()">
    <x-sections.home.hero />
    <x-sections.home.announcements :announcements="$announcements" />
    <x-sections.home.events :events="$events" />
    <livewire:event-highlights :limit="6" />
    <x-sections.home.principles />
    <x-sections.home.explore :convention-posters="$conventionPosters" />
    <x-sections.home.gallery :gallery-photos="$galleryPhotos" />
    <x-sections.home.impact />
    <x-sections.home.contact />
</x-layouts.app>
