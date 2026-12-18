<?php

namespace App\Providers\Filament;

use App\Filament\Resources\Announcements\AnnouncementResource;
use App\Filament\Resources\AnnualAttendees\AnnualAttendeeResource;
use App\Filament\Resources\ChapterPresidents\ChapterPresidentResource;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\GalleryAlbums\GalleryAlbumResource;
use App\Filament\Resources\LeadershipTerms\LeadershipTermResource;
use App\Filament\Resources\MemberAccounts\MemberAccountResource;
use App\Filament\Resources\MemberChangeRequests\MemberChangeRequestResource;
use App\Filament\Resources\Members\MemberResource;
use App\Filament\Resources\MidyearAttendees\MidyearAttendeeResource;
use App\Filament\Resources\OfficerProfiles\OfficerProfileResource;
use App\Filament\Resources\SyncBatches\SyncBatchResource;
use App\Filament\Widgets\AdministrationOverview;
use App\Http\Middleware\PreventPrivateHistoryCaching;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('PSA Administration')
            ->colors(['primary' => Color::Blue])
            ->pages([Dashboard::class])
            ->widgets([AdministrationOverview::class])
            ->resources([AnnouncementResource::class, EventResource::class, AnnualAttendeeResource::class, MidyearAttendeeResource::class, LeadershipTermResource::class, OfficerProfileResource::class, ChapterPresidentResource::class, GalleryAlbumResource::class, MemberResource::class, MemberChangeRequestResource::class, SyncBatchResource::class, MemberAccountResource::class])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                PreventPrivateHistoryCaching::class,
            ])
            ->authMiddleware([Authenticate::class]);
    }
}
