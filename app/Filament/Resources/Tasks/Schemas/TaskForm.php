<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Facades\Filament;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->disabled(fn () => Filament::auth()->user()?->hasRole('member')),
                Textarea::make('description')
                    ->columnSpanFull()
                    ->disabled(fn () => Filament::auth()->user()?->hasRole('member')),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'to_do' => 'To Do',
                        'in_progress' => 'In Progress',
                        'done' => 'Done',
                    ])
                    ->default('to_do')
                    ->required(),
                Select::make('assigned_to')
                    ->label('Assignee')
                    ->relationship('assignee', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled(fn () => Filament::auth()->user()?->hasRole('member')),
                DatePicker::make('due_date')
                    ->disabled(fn () => Filament::auth()->user()?->hasRole('member')),
            ]);
    }
}
