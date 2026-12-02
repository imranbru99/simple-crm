<?php

namespace App\Filament\DeskWidgets;

use App\Models\CrmAccount;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Accounts', (string) CrmAccount::query()->count())
                ->description('Deskcrm records')
                ->color('primary'),
        ];
    }
}
