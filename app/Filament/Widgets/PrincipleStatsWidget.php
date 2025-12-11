<?php

namespace App\Filament\Widgets;

use App\Models\Principle;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PrincipleStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    public function getHeading(): ?string
    {
        return "Statistik Principles";
    }
    protected function getCards(): array
    {

        $total = Principle::count();
        $active = Principle::where('is_active', true)->count();
        $inactive = Principle::where('is_active', false)->count();
        return [
            // Total Principle
            Stat::make('Total Principles', $total)
            ->description('All principles in the system')
            ->descriptionIcon('heroicon-o-light-bulb')
            ->chart([3, 4, 3, 5, 6, 5, 7])
            ->color('warning'),
            // Active Principle
            Stat::make('Active Principle', $active)
            ->description('Active Principle')
            ->descriptionIcon('heroicon-o-check-circle')
                ->chart([4, 6, 5, 7, 6, 8, 7])
                ->color('success'),
            // Tidak Aktive Principle
            Stat::make('Inactive Principle', $inactive)
            ->description('Inactive Principle')
            ->descriptionIcon('heroicon-o-x-circle')
                ->chart([4, 6, 5, 7, 6, 8, 7])
                ->color('danger'),
        ];
    }
}

