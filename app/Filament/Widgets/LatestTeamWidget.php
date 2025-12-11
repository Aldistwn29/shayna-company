<?php

namespace App\Filament\Widgets;

use App\Models\Team;
use Filament\Tables;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestTeamWidget extends TableWidget
{
    protected static ?string $heading = 'Latest Team Members';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        return Team::query()
            ->latest()
            ->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\ImageColumn::make('image_url')->label('Foto')->square()->height(50),
            Tables\Columns\TextColumn::make('name')->label('Nama'),
            Tables\Columns\TextColumn::make('position')->label('Posisi')->limit(40),
            Tables\Columns\TextColumn::make('location')->label('Lokasi')->limit(40),
            Tables\Columns\IconColumn::make('is_active')->boolean()->label('Aktif'),
            Tables\Columns\TextColumn::make('created_at')->since()->label('Ditambahkan'),
        ];
    }
}

