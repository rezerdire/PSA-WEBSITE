<?php

namespace App\Filament\Widgets;

use App\Models\ConventionAttendee;
use App\Models\ConventionCertificateDownload;
use App\Models\Event;
use App\Models\LegacyCertificateAttempt;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdministrationOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make('Events & programs', Event::count())->description('Manage publishing and posters')->url(route('filament.admin.resources.events.index')),
            Stat::make('Convention attendees', ConventionAttendee::count())->description('Manage attendee records')->url(route('filament.admin.resources.convention-attendees.index')),
            Stat::make('Downloads prepared', ConventionCertificateDownload::count())->description('Open attendee certificate activity')->url(route('filament.admin.resources.convention-attendees.index')),
            Stat::make('Legacy attempts', LegacyCertificateAttempt::count())->description('Open attendee certificate activity')->url(route('filament.admin.resources.convention-attendees.index')),
        ];
    }
}
