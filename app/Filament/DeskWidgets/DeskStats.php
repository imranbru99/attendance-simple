<?php

namespace App\Filament\DeskWidgets;

use App\Models\AttendanceMark;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Attendance', (string) AttendanceMark::query()->count())
                ->description('Attend records')
                ->color('primary'),
        ];
    }
}
