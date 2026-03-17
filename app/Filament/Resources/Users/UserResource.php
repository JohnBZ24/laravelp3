<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }
    
    public static function getEloquentQuery(): Builder
    {
        $query =  parent::getEloquentQuery();
        /** @var User|null $user */
        $user = Filament::auth()->user();
        if($user?->hasRole('manager'))
            {
                $query->role('member');
            }
        if($user?->hasRole('member')){
            $query->whereKey(-1);
        }
        return $query;
    }

 public static function canViewAny(): bool
    {
        return Filament::auth()->user()?->hasAnyRole(['super_admin', 'manager']) ?? false;
    }
    public static function canCreate(): bool
    {
        return Filament::auth()->user()?->hasAnyRole(['super_admin', 'manager']) ?? false;
    }
    public static function canEdit(Model $record): bool
    {
        /** @var User|null $user */
        $user = Filament::auth()->user();
        if (! $user) {
            return false;
        }
        if ($user->hasRole('super_admin')) {
            return true;
        }
        return $user->hasRole('manager') && $record->hasRole('member');
    }
    public static function canDelete(Model $record): bool
    {
        return Filament::auth()->user()?->hasRole('super_admin') ?? false;
    }
    public static function canDeleteAny(): bool
    {
        return Filament::auth()->user()?->hasRole('super_admin') ?? false;
    }
    public static function getRelations(): array
    {
        return [];
    }
    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}   
