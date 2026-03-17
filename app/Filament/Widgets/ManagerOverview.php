<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ManagerOverview extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return Filament::auth()->user()?->hasRole('manager') ?? false;
    }

    protected function getStats(): array
    {
        $userId = Filament::auth()->id();

        return [
            Stat::make('Tasks Created By Me', (string) Task::where('created_by', $userId)->count()),
            Stat::make(
                'Pending Tasks',
                (string) Task::where('created_by', $userId)
                    ->whereIn('status', [Task::STATUS_TODO, Task::STATUS_IN_PROGRESS])
                    ->count()
            ),
            Stat::make('All Members', (string) User::role('member')->count()),
        ];
    }
}
