<?php

namespace App\Filament\Widgets;

use App\Models\Team;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TeamStatsWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    public function getHeading(): ?string
    {
        return 'Statistik Tim';
    }

    protected function getCards(): array
    {
        $total = Team::count();
        $active = Team::where('is_active', true)->count();
        $inactive = Team::where('is_active', false)->count();

        return [
            Stat::make('Total Anggota', $total)
                ->description('Semua anggota tim')
                ->descriptionIcon('heroicon-o-users')
                ->chart([3, 4, 3, 5, 6, 5, 7])
                ->color('primary'),
            Stat::make('Aktif', $active)
                ->description('Anggota aktif')
                ->descriptionIcon('heroicon-o-check-circle')
                ->chart([4, 6, 5, 7, 6, 8, 7])
                ->color('success'),
            Stat::make('Nonaktif', $inactive)
                ->description('Anggota tidak aktif')
                ->descriptionIcon('heroicon-o-x-circle')
                ->chart([2, 3, 2, 4, 3, 4, 3])
                ->color('danger'),
        ];
    }
}

