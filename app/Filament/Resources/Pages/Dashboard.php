<?php

namespace App\Filament\Resources\NoneResource\Pages;

use App\Filament\Resources\NoneResource;
use Filament\Resources\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\PrincipleStatsWidget::class,
            \App\Filament\Widgets\LatestPrinciplesWidget::class,
            \App\Filament\Widgets\TeamStatsWidget::class,
            \App\Filament\Widgets\LatestTeamWidget::class,
        ];
    }
}
