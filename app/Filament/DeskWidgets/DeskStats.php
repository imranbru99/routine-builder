<?php

namespace App\Filament\DeskWidgets;

use App\Models\RoutineStep;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Routine', (string) RoutineStep::query()->count())
                ->description('Routinestep records')
                ->color('primary'),
        ];
    }
}
