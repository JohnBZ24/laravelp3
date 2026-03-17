<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SuperAdminOverview extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return Filament::auth()->user()?->hasRole('super_admin') ?? false;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', (string) User::count()),
            Stat::make('Total Tasks', (string) Task::count()),
            Stat::make('In Progress', (string) Task::where('status', Task::STATUS_IN_PROGRESS)->count()),
            Stat::make('Done Tasks', (string) Task::where('status', Task::STATUS_DONE)->count()),
        ];
    }
}
