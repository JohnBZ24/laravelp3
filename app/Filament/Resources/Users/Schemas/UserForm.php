<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->maxLength(255),
                Select::make('role')
                    ->label('Role')
                    ->options(function (): array {
                        $user = Filament::auth()->user();
                        if (! $user) {
                            return [];
                        }
                        if ($user->hasRole('super_admin')) {
                            return [
                                'super_admin' => 'Super Admin',
                                'manager' => 'Manager',
                                'member' => 'Member',
                            ];
                        }
                        if ($user->hasRole('manager')) {
                            return [
                                'member' => 'Member',
                            ];
                        }
                        return [];
                    })
                    ->required()
                    ->dehydrated(false),
            ]);
    }
}
