<?php

namespace App\Filament\Resources\ConventionAttendees;

use App\Filament\Resources\ConventionAttendees\Pages\ManageConventionAttendees;
use App\Models\ConventionAttendee;
use App\Models\ConventionCertificateDownload;
use App\Models\LegacyCertificateAttempt;
use App\Services\ConventionAttendeeImporter;
use App\Services\ConventionCertificate;
use App\Services\ConventionEvaluationResponses;
use App\Services\LegacyCertificateAttemptImporter;
use App\Services\MidyearAttendeeImporter;
use App\Support\PsaId;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ConventionAttendeeResource extends Resource
{
    protected static ?string $model = ConventionAttendee::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Annual Attendees 2026';

    protected static string|\UnitEnum|null $navigationGroup = 'Conventions';

    public static function conventionKey(): string
    {
        return 'annual-2026';
    }

    public static function conventionLabel(): string
    {
        return 'Annual Attendees 2026';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('convention_key', static::conventionKey());
    }

    public static function tableHeaderActions(): array
    {
        return [CreateAction::make(), static::importAction()];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('convention_key')
                ->label('Convention')
                ->options([
                    static::conventionKey() => static::conventionLabel(),
                ])
                ->required()
                ->default('annual-2026'),
            TextInput::make('psa_id')
                ->label('PSA ID')
                ->required()
                ->maxLength(100)
                ->unique(
                    ignoreRecord: true,
                    modifyRuleUsing: fn ($rule, $get) => $rule->where('convention_key', $get('convention_key')),
                )
                ->helperText('Numeric IDs use at least four digits; 1 becomes 0001.')
                ->mutateStateForValidationUsing(fn (?string $state): string => PsaId::normalize($state ?? ''))
                ->dehydrateStateUsing(fn (?string $state): string => PsaId::normalize($state ?? '')),
            Select::make('record_type')->label('Member type')->options(['member' => 'Member', 'nonmember' => 'Nonmember'])->required(),
            TextInput::make('first_name')->maxLength(255),
            TextInput::make('middle_name')->maxLength(255),
            TextInput::make('last_name')->maxLength(255),
            TextInput::make('payment_ref_no')->label('Payment reference')->maxLength(255),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->withCount('certificateDownloads')
                ->withCount('legacyCertificateAttempts')
                ->withCount([
                    'legacyCertificateAttempts as failed_certificate_attempts_count' => fn (Builder $attempts): Builder => $attempts
                        ->where(function (Builder $query): void {
                            $query->whereNotNull('failure_stage')
                                ->orWhereIn('status', ['failed', 'rejected', 'error']);
                        }),
                ])
                ->withMax('certificateDownloads', 'created_at'))
            ->columns([
                TextColumn::make('convention_key')
                    ->label('Convention')
                    ->formatStateUsing(fn (string $state): string => $state === static::conventionKey()
                        ? static::conventionLabel()
                        : str($state)->replace('-', ' ')->title()->toString())
                    ->badge()
                    ->sortable(),
                TextColumn::make('psa_id')
                    ->label('PSA ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Full name')
                    ->state(fn (ConventionAttendee $record): string => implode(' ', array_filter([
                        $record->first_name,
                        $record->middle_name,
                        $record->last_name,
                    ])))
                    ->searchable(['first_name', 'middle_name', 'last_name'])
                    ->placeholder('Incomplete'),
                TextColumn::make('download_status')
                    ->label('Download status')
                    ->state(fn (ConventionAttendee $record): string => $record->certificate_downloads_count > 0 ? 'Downloaded' : 'Not downloaded')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Downloaded' ? 'success' : 'gray'),
                TextColumn::make('record_type')
                    ->label('Member type')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->badge()
                    ->color(fn (string $state): string => $state === 'member' ? 'primary' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('convention_key')
                    ->label('Convention')
                    ->options([
                        static::conventionKey() => static::conventionLabel(),
                    ]),
                SelectFilter::make('record_type')
                    ->label('Member type')
                    ->options(['member' => 'Member', 'nonmember' => 'Nonmember']),
                SelectFilter::make('certificate_readiness')
                    ->label('Certificate availability')
                    ->options(['ready' => 'Ready', 'incomplete' => 'Incomplete'])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'ready' => $query->whereNotNull('first_name')->whereNotNull('last_name'),
                            'incomplete' => $query->where(function (Builder $query): void {
                                $query->whereNull('first_name')->orWhereNull('last_name');
                            }),
                            default => $query,
                        };
                    }),
                SelectFilter::make('download_status')
                    ->label('Download status')
                    ->options(['downloaded' => 'Downloaded', 'not_downloaded' => 'Not downloaded'])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'downloaded' => $query->whereHas('certificateDownloads'),
                            'not_downloaded' => $query->whereDoesntHave('certificateDownloads'),
                            default => $query,
                        };
                    }),
                Filter::make('failed_attempts')
                    ->label('Failed download attempts')
                    ->query(fn (Builder $query): Builder => $query->whereHas(
                        'legacyCertificateAttempts',
                        fn (Builder $attempts): Builder => $attempts->where(function (Builder $query): void {
                            $query->whereNotNull('failure_stage')
                                ->orWhereIn('status', ['failed', 'rejected', 'error']);
                        }),
                    )),
            ])
            ->headerActions(static::tableHeaderActions())
            ->recordActions([
                EditAction::make(),
                self::viewDownloadAttemptsAction(),
            ])
            ->defaultSort('last_name')
            ->paginated([20, 50, 100]);
    }

    public static function importAction(): Action
    {
        return Action::make('import')
            ->label('Import CSV')
            ->icon('heroicon-o-arrow-up-tray')
            ->modalHeading('Import legacy CSV')
            ->form([
                Select::make('convention_key')
                    ->label('Convention')
                    ->options([
                        static::conventionKey() => static::conventionLabel(),
                    ])
                    ->default(static::conventionKey())
                    ->required(),
                Select::make('type')
                    ->label('CSV format')
                    ->options([
                        'auto' => 'Auto-detect legacy CSV',
                        'member' => 'Member attendee CSV',
                        'nonmember' => 'Nonmember attendee CSV',
                    ])
                    ->default('auto')
                    ->required(),
                FileUpload::make('file')
                    ->label('CSV file')
                    ->disk('local')
                    ->directory('attendee-imports')
                    ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                    ->maxSize(10240)
                    ->helperText('Auto-detects master_lists.csv and certificate_attempts.csv, plus member and nonmember attendee CSV formats.')
                    ->required(),
            ])
            ->action(function (array $data): void {
                $path = $data['file'] ?? null;

                if (! is_string($path)) {
                    Notification::make()->danger()->title('Select a CSV file first.')->send();

                    return;
                }

                $storedPath = Storage::disk('local')->path($path);

                try {
                    if (self::isCertificateAttemptsCsv($storedPath)) {
                        $summary = app(LegacyCertificateAttemptImporter::class)->import($storedPath);
                        Notification::make()
                            ->success()
                            ->title('Certificate attempts imported')
                            ->body("Imported {$summary['added']} attempts; {$summary['unchanged']} already present; {$summary['skipped']} skipped.")
                            ->send();
                    } else {
                        $summary = app(ConventionAttendeeImporter::class)->import(
                            $storedPath,
                            $data['type'] ?? 'auto',
                            false,
                            $data['convention_key'] ?? 'annual-2026',
                        );
                        Notification::make()
                            ->success()
                            ->title('Attendees imported')
                            ->body("Imported {$summary['count']} records."
                                .($summary['incomplete'] > 0 ? " {$summary['incomplete']} need name correction." : '')
                                .($summary['missing_id'] > 0 ? " {$summary['missing_id']} rows without a PSA ID were skipped." : ''))
                            ->send();
                    }
                } catch (Throwable $exception) {
                    Notification::make()
                        ->danger()
                        ->title('Import failed')
                        ->body($exception->getMessage())
                        ->send();
                } finally {
                    Storage::disk('local')->delete($path);
                }
            });
    }

    public static function midyearImportAction(): Action
    {
        return Action::make('importMidyear')
            ->label('Import Midyear CSVs')
            ->icon('heroicon-o-arrow-up-tray')
            ->modalHeading('Merge Midyear Attendees 2026 CSVs')
            ->form([
                FileUpload::make('registration')
                    ->label('Registration CSV')
                    ->disk('local')
                    ->directory('attendee-imports')
                    ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                    ->required(),
                FileUpload::make('vips')
                    ->label('VIPs CSV')
                    ->disk('local')
                    ->directory('attendee-imports')
                    ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                    ->required(),
            ])
            ->action(function (array $data): void {
                $registration = $data['registration'] ?? null;
                $vips = $data['vips'] ?? null;

                if (! is_string($registration) || ! is_string($vips)) {
                    Notification::make()->danger()->title('Select both Midyear CSV files first.')->send();

                    return;
                }

                try {
                    $summary = app(MidyearAttendeeImporter::class)->import(
                        Storage::disk('local')->path($registration),
                        Storage::disk('local')->path($vips),
                    );
                    Notification::make()
                        ->success()
                        ->title('Midyear attendees imported')
                        ->body("Merged {$summary['total']} records ({$summary['registration']} registration, {$summary['vips']} VIP).")
                        ->send();
                } catch (Throwable $exception) {
                    Notification::make()->danger()->title('Midyear import failed')->body($exception->getMessage())->send();
                } finally {
                    Storage::disk('local')->delete([$registration, $vips]);
                }
            });
    }

    private static function isCertificateAttemptsCsv(string $path): bool
    {
        $file = fopen($path, 'r');

        if ($file === false) {
            return false;
        }

        try {
            $header = fgetcsv($file, escape: '');

            if ($header === false) {
                return false;
            }

            $columns = array_map(
                fn ($value): string => trim(preg_replace('/[^a-z0-9]+/', '_', strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value)))), '_'),
                $header,
            );

            return count(array_intersect([
                'id',
                'psa_id',
                'psa_id_normalized',
                'attendee_name',
                'action',
                'status',
                'failure_stage',
                'created_at',
                'updated_at',
            ], $columns)) === 9;
        } finally {
            fclose($file);
        }
    }

    public static function certificateAction(): Action
    {
        return Action::make('certificate')
            ->label('Download certificate')
            ->visible(fn (ConventionAttendee $record): bool => filled($record->first_name) && filled($record->last_name))
            ->action(function (ConventionAttendee $record) {
                Gate::authorize('downloadCertificate', $record);
                $record = ConventionAttendee::findOrFail($record->getKey());
                if (blank($record->first_name) || blank($record->last_name)) {
                    Notification::make()->danger()->title('Complete the attendee name first.')->send();

                    return null;
                }
                $configKey = $record->convention_key === 'midyear-2026' ? 'midyear' : 'convention';

                try {
                    $completed = app(ConventionEvaluationResponses::class)->hasResponse($record->psa_id, $configKey);
                } catch (ConnectionException|RuntimeException $exception) {
                    Notification::make()->danger()->title('Evaluation verification is unavailable. Please try again later.')->send();

                    return null;
                }
                if (! $completed) {
                    Notification::make()->warning()->title('The attendee must complete the evaluation before downloading a certificate.')->send();

                    return null;
                }
                $response = app(ConventionCertificate::class)->create($record, false, $configKey);
                ConventionCertificateDownload::create([
                    'convention_attendee_id' => $record->id,
                    'download_source' => 'admin',
                    'created_at' => now(),
                ]);

                $filename = preg_replace('/[^a-zA-Z0-9._-]/', '-', $record->psa_id).'-'.(config($configKey.'.certificate_filename') ?? 'annual-convention-certificate.pdf');

                return response()->streamDownload(static function () use ($response): void {
                    echo $response->getContent();
                }, $filename, ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store']);
            });
    }

    public static function viewDownloadAttemptsAction(): Action
    {
        return Action::make('viewDownloadAttempts')
            ->label('View Download Attempts')
            ->icon('heroicon-o-eye')
            ->color('gray')
            ->modalHeading(fn (ConventionAttendee $record): string => "Certificate activity · {$record->psa_id}")
            ->slideOver()
            ->extraModalFooterActions([self::certificateAction()])
            ->schema(function (ConventionAttendee $record): array {
                $summary = self::getDownloadSummary($record);
                $history = self::getDownloadAttemptHistory($record);

                return [
                    Section::make('Summary')
                        ->schema([
                            TextEntry::make('total_attempts')->label('Total attempts')->state($summary['total_attempts']),
                            TextEntry::make('failed_attempts')->label('Failed attempts')->state($summary['failed_attempts']),
                            TextEntry::make('successful_downloads')->label('Successful downloads')->state($summary['successful_downloads']),
                            TextEntry::make('last_download')->label('Last download')->placeholder('—')->state($summary['last_download']),
                        ])
                        ->columns(4),
                    Section::make('Download history')
                        ->schema([
                            RepeatableEntry::make('attempts')
                                ->hiddenLabel()
                                ->state($history)
                                ->placeholder('No certificate download attempts recorded.')
                                ->schema([
                                    TextEntry::make('status')
                                        ->badge()
                                        ->color(fn (string $state): string => in_array($state, ['Successful', 'Prepared'], true) ? 'success' : (in_array($state, ['Requested'], true) ? 'warning' : 'danger')),
                                    TextEntry::make('source')
                                        ->badge()
                                        ->color(fn (string $state): string => $state === 'Administrator' ? 'primary' : ($state === 'Attendee' ? 'success' : 'gray')),
                                    TextEntry::make('timestamp')->label('Timestamp'),
                                    TextEntry::make('action')->label('Action')->placeholder('—'),
                                    TextEntry::make('failure_reason')->label('Failure reason')->placeholder('—'),
                                    TextEntry::make('metadata')->label('Details')->placeholder('—'),
                                ])
                                ->columns(2),
                        ]),
                ];
            })
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Close');
    }

    /**
     * @return array{total_attempts: string, failed_attempts: string, successful_downloads: string, last_download: ?string}
     */
    private static function getDownloadSummary(ConventionAttendee $record): array
    {
        $successfulDownloads = isset($record->certificate_downloads_count)
            ? (int) $record->certificate_downloads_count
            : $record->certificateDownloads()->count();
        $legacyAttempts = isset($record->legacy_certificate_attempts_count)
            ? (int) $record->legacy_certificate_attempts_count
            : $record->legacyCertificateAttempts()->count();
        $failedAttempts = isset($record->failed_certificate_attempts_count)
            ? (int) $record->failed_certificate_attempts_count
            : $record->legacyCertificateAttempts()
                ->where(function (Builder $query): void {
                    $query->whereNotNull('failure_stage')
                        ->orWhereIn('status', ['failed', 'rejected', 'error']);
                })
                ->count();
        $lastDownload = $record->certificate_downloads_max_created_at
            ?? $record->certificateDownloads()->max('created_at');

        return [
            'total_attempts' => (string) ($successfulDownloads + $legacyAttempts),
            'failed_attempts' => (string) $failedAttempts,
            'successful_downloads' => (string) $successfulDownloads,
            'last_download' => $lastDownload ? CarbonImmutable::parse($lastDownload)->format('M j, Y g:i A') : null,
        ];
    }

    /**
     * @return list<array{status: string, source: string, timestamp: string, action: ?string, failure_reason: ?string, metadata: ?string}>
     */
    private static function getDownloadAttemptHistory(ConventionAttendee $record): array
    {
        $downloads = $record->certificateDownloads()->get()->map(fn (ConventionCertificateDownload $download): array => [
            'status' => 'Successful',
            'source' => $download->download_source === 'admin' ? 'Administrator' : 'Attendee',
            'timestamp' => $download->created_at?->format('Y-m-d H:i:s') ?? '',
            'action' => 'Certificate download',
            'failure_reason' => null,
            'metadata' => $download->download_source === 'admin' ? 'Prepared from the administration panel.' : 'Downloaded from the attendee portal.',
            'sort_timestamp' => $download->created_at?->timestamp ?? 0,
        ]);
        $legacyAttempts = $record->legacyCertificateAttempts()->get()->map(function (LegacyCertificateAttempt $attempt): array {
            $isFailed = filled($attempt->failure_stage) || in_array($attempt->status, ['failed', 'rejected', 'error'], true);

            return [
                'status' => $isFailed ? 'Failed' : ucfirst($attempt->status),
                'source' => 'Legacy import',
                'timestamp' => $attempt->source_created_at,
                'action' => ucfirst($attempt->action),
                'failure_reason' => $attempt->failure_stage,
                'metadata' => 'Historical certificate activity.',
                'sort_timestamp' => CarbonImmutable::parse($attempt->source_created_at)->timestamp,
            ];
        });

        return $downloads
            ->concat($legacyAttempts)
            ->sortByDesc('sort_timestamp')
            ->map(fn (array $attempt): array => [
                'status' => $attempt['status'],
                'source' => $attempt['source'],
                'timestamp' => $attempt['timestamp'],
                'action' => $attempt['action'],
                'failure_reason' => $attempt['failure_reason'],
                'metadata' => $attempt['metadata'],
            ])
            ->values()
            ->all();
    }

    public static function getPages(): array
    {
        return ['index' => ManageConventionAttendees::route('/')];
    }
}
