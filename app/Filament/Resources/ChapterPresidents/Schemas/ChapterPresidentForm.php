<?php

namespace App\Filament\Resources\ChapterPresidents\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class ChapterPresidentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('leadership_term_id')
                    ->label('Term')
                    ->relationship('leadershipTerm', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn ($livewire): ?int => $livewire instanceof RelationManager
                        ? $livewire->getOwnerRecord()->getKey()
                        : null)
                    ->required(),
                Select::make('region')
                    ->options(['Luzon' => 'Luzon', 'Visayas' => 'Visayas', 'Mindanao' => 'Mindanao'])
                    ->required(),
                TextInput::make('chapter_name')
                    ->label('Chapter name')
                    ->helperText('Use the chapter or region label shown on the public page.')
                    ->required()
                    ->maxLength(255),
                TextInput::make('president_name')
                    ->label('President name')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('photo_path')
                    ->label('Profile photo')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(10240)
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
                    ->directory('chapters/presidents')
                    ->visibility('public')
                    ->preventFilePathTampering()
                    ->imageEditor(),
                Toggle::make('is_regional_lead')
                    ->label('Regional director')
                    ->helperText('Places this record at the top of its regional org chart.')
                    ->default(false),
                Toggle::make('is_published')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Display order')
                    ->integer()
                    ->default(0)
                    ->required(),
            ])
            ->columns(2);
    }
}
