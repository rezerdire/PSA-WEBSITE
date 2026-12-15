<?php

namespace App\Filament\Resources\OfficerProfiles\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class OfficerProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Officer profile')
                    ->tabs([
                        Tabs\Tab::make('Basic Information')
                            ->schema([
                                TextInput::make('full_name')->required()->maxLength(255),
                                TextInput::make('credentials')->label('Professional credentials')->maxLength(255),
                                TextInput::make('specialization')->label('Medical specialization')->maxLength(255),
                                TextInput::make('affiliation')->label('Hospital or institutional affiliation')->maxLength(255),
                                Textarea::make('biography')->rows(6)->maxLength(10000)->columnSpanFull(),
                            ])
                            ->columns(2),
                        Tabs\Tab::make('Organizational Appointment')
                            ->schema([
                                Section::make('Reusable profile')
                                    ->description('Appointments are managed below this form. The same profile can be assigned to multiple leadership terms without duplicating professional information.')
                                    ->schema([]),
                            ]),
                        Tabs\Tab::make('Professional Background and CV')
                            ->schema([
                                self::repeater('education_and_training', 'Education and training', [
                                    TextInput::make('institution')->required()->maxLength(255),
                                    TextInput::make('degree')->required()->maxLength(255),
                                    TextInput::make('field')->label('Field or specialty')->maxLength(255),
                                    TextInput::make('start_year')->integer()->minValue(1900)->maxValue(2100),
                                    TextInput::make('end_year')->integer()->minValue(1900)->maxValue(2100),
                                    Textarea::make('description')->rows(3)->maxLength(2000)->columnSpanFull(),
                                    Toggle::make('is_visible')->label('Show publicly')->default(true),
                                ]),
                                self::repeater('professional_experience', 'Professional experience', [
                                    TextInput::make('organization')->required()->maxLength(255),
                                    TextInput::make('title')->label('Role or title')->required()->maxLength(255),
                                    TextInput::make('start_year')->integer()->minValue(1900)->maxValue(2100),
                                    TextInput::make('end_year')->integer()->minValue(1900)->maxValue(2100),
                                    Textarea::make('description')->rows(3)->maxLength(2000)->columnSpanFull(),
                                    Toggle::make('is_visible')->label('Show publicly')->default(true),
                                ]),
                                self::repeater('certifications', 'Certifications', [
                                    TextInput::make('name')->required()->maxLength(255),
                                    TextInput::make('issuer')->maxLength(255),
                                    TextInput::make('year')->integer()->minValue(1900)->maxValue(2100),
                                    Textarea::make('description')->rows(3)->maxLength(2000)->columnSpanFull(),
                                    Toggle::make('is_visible')->label('Show publicly')->default(true),
                                ]),
                                self::repeater('awards', 'Awards and achievements', [
                                    TextInput::make('name')->required()->maxLength(255),
                                    TextInput::make('issuer')->maxLength(255),
                                    TextInput::make('year')->integer()->minValue(1900)->maxValue(2100),
                                    Textarea::make('description')->rows(3)->maxLength(2000)->columnSpanFull(),
                                    Toggle::make('is_visible')->label('Show publicly')->default(true),
                                ]),
                                self::repeater('publications', 'Research and publications', [
                                    TextInput::make('title')->required()->maxLength(500),
                                    TextInput::make('venue')->label('Journal or venue')->maxLength(255),
                                    TextInput::make('year')->integer()->minValue(1900)->maxValue(2100),
                                    TextInput::make('url')->url()->maxLength(2048),
                                    Textarea::make('description')->rows(3)->maxLength(2000)->columnSpanFull(),
                                    Toggle::make('is_visible')->label('Show publicly')->default(true),
                                ]),
                                self::repeater('memberships', 'Professional memberships', [
                                    TextInput::make('organization')->required()->maxLength(255),
                                    TextInput::make('role')->maxLength(255),
                                    TextInput::make('year')->integer()->minValue(1900)->maxValue(2100),
                                    Toggle::make('is_visible')->label('Show publicly')->default(true),
                                ]),
                            ]),
                        Tabs\Tab::make('Documents and Visibility')
                            ->schema([
                                FileUpload::make('photo_path')
                                    ->label('Official portrait')
                                    ->disk('public')
                                    ->getUploadedFileUsing(static function (FileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                                        $storage = Storage::disk('public');

                                        if (! $storage->exists($file)) {
                                            return null;
                                        }

                                        $storedUrl = $storage->url($file);
                                        $relativeUrl = parse_url($storedUrl, PHP_URL_PATH) ?: $storedUrl;
                                        $query = parse_url($storedUrl, PHP_URL_QUERY);

                                        if ($query) {
                                            $relativeUrl .= '?'.$query;
                                        }

                                        return [
                                            'name' => is_array($storedFileNames)
                                                ? ($storedFileNames[$file] ?? basename($file))
                                                : ($storedFileNames ?? basename($file)),
                                            'size' => $storage->size($file),
                                            'type' => $storage->mimeType($file),
                                            'url' => str_replace(' ', '%20', $relativeUrl),
                                        ];
                                    })
                                    ->directory('organization/officers')
                                    ->visibility('public')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120)
                                    ->preventFilePathTampering(),
                                FileUpload::make('cv_path')
                                    ->label('Curriculum vitae document')
                                    ->disk('local')
                                    ->directory('organization/officers/cv')
                                    ->visibility('private')
                                    ->acceptedFileTypes([
                                        'application/pdf',
                                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    ])
                                    ->maxSize(10240)
                                    ->downloadable()
                                    ->preventFilePathTampering(),
                                Toggle::make('is_visible')->label('Publish professional profile')->default(false),
                                Toggle::make('cv_is_visible')->label('Allow public CV download')->default(false),
                                Toggle::make('education_is_visible')->label('Show education and training')->default(true),
                                Toggle::make('experience_is_visible')->label('Show professional experience')->default(true),
                                Toggle::make('certifications_are_visible')->label('Show certifications')->default(true),
                                Toggle::make('awards_are_visible')->label('Show awards and achievements')->default(true),
                                Toggle::make('publications_are_visible')->label('Show research and publications')->default(true),
                                Toggle::make('memberships_are_visible')->label('Show professional memberships')->default(true),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpanFull()
                    ->persistTabInQueryString(),
            ]);
    }

    /**
     * @param  array<int, Field>  $schema
     */
    private static function repeater(string $name, string $label, array $schema): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->schema($schema)
            ->columns(2)
            ->collapsed()
            ->reorderable()
            ->defaultItems(0)
            ->addActionLabel("Add {$label}");
    }
}
