<?php

namespace App\Filament\DeskWidgets;

use App\Models\FilePlace;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Files', (string) FilePlace::query()->count())
                ->description('Filebin records')
                ->color('primary'),
        ];
    }
}
