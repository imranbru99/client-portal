<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientRoomItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Client room', (string) ClientRoomItem::query()->count())
                ->description('Clientroom records')
                ->color('primary'),
        ];
    }
}
