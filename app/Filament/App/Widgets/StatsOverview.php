<?php

namespace App\Filament\App\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Support\Enums\IconPosition;

class StatsOverview extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return auth()->user()->can('Widget:Modulos');
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Modulo', 'Modulo 01')
                ->description('acceso directo')
                ->color('primary')
                ->descriptionIcon('heroicon-s-arrow-top-right-on-square', IconPosition::Before)
                ->url(route('filament.moduledemo.pages.dashboard')),
            Stat::make('Modulo', 'Modulo 02')
                ->description('acceso directo')
                ->color('primary')
                ->descriptionIcon('heroicon-s-arrow-top-right-on-square' , IconPosition::Before)
                ->url(route('filament.moduledemo.pages.dashboard')),
            Stat::make('Modulo', 'Modulo 03')
                ->description('acceso directo')
                ->color('primary')
                ->descriptionIcon('heroicon-s-arrow-top-right-on-square' , IconPosition::Before)
                ->url(route('filament.moduledemo.pages.dashboard'))
        ];
    }
}
