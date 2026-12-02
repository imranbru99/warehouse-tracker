<?php

namespace App\Filament\DeskWidgets;

use App\Models\WareBin;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Warehouse', (string) WareBin::query()->count())
                ->description('Warebin records')
                ->color('primary'),
        ];
    }
}
