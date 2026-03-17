<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class MemberOverview extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return Filament::auth()->user()?->hasRole('member') ?? false;
    }

    protected function getStats(): array
    {
        $userId = Filament::auth()->id();
        $today = Carbon::today()->toDateString();

        return [
            Stat::make('My To Do', (string) Task::where('assigned_to', $userId)->where('status', Task::STATUS_TODO)->count()),
            Stat::make(
                'My In Progress',
                (string) Task::where('assigned_to', $userId)->where('status', Task::STATUS_IN_PROGRESS)->count()
            ),
            Stat::make('My Done', (string) Task::where('assigned_to', $userId)->where('status', Task::STATUS_DONE)->count()),
            Stat::make(
                'Overdue',
                (string) Task::where('assigned_to', $userId)
                    ->whereDate('due_date', '<', $today)
                    ->where('status', '!=', Task::STATUS_DONE)
                    ->count()
            ),
        ];
    }
}
