<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Page;
use Filament\Pages\Dashboard as BaseDashboard;
use UnitEnum;

class CustomDashboard extends BaseDashboard
{
    protected static string|null|UnitEnum $navigationGroup = 'General';

    protected static ?string $title = 'Administracion';

    protected static bool $shouldRegisterNavigation = false;

}
