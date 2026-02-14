<?php

namespace App\Filament\App\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Support\Enums\IconPosition;

class AdminSystem extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        // using the Spatie Laravel Permission package:
        return auth()->user()->can('Widget:System');
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Admin', 'Configuraciones')
                ->description('acceso directo')
                ->color('primary')
                ->descriptionIcon('heroicon-s-arrow-top-right-on-square' , IconPosition::Before)
                ->url(route('filament.admin.pages.custom-dashboard'))
        ];
    }
}
