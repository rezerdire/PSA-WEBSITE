<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('created_at')->dateTime()->sortable(),
            TextColumn::make('action')->badge()->searchable(),
            TextColumn::make('actor.name')->label('Actor')->searchable(),
            TextColumn::make('subject_type')->label('Subject')->formatStateUsing(fn (?string $state): string => class_basename((string) $state)),
            TextColumn::make('subject_id')->label('Subject ID'),
            TextColumn::make('ip_address')->label('IP address'),
        ])->paginated([25, 50, 100]);
    }
}
