<?php

namespace App\Filament\Widgets;

use App\Models\Principle;
use Filament\Tables;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestPrinciplesWidget extends TableWidget
{
    protected static ?string $heading = 'Latest Principle';
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    protected function getTableQuery() : Builder
    {
        return Principle::latest()->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\ImageColumn::make('image_url')->label('Image'),
            Tables\Columns\TextColumn::make('title'),
            Tables\Columns\TextColumn::make('description')->limit(50),
            Tables\Columns\IconColumn::make('is_active')
                ->boolean()
                ->label('Status'),
            Tables\Columns\TextColumn::make('created_at')->since(),
        ];
    }
}

