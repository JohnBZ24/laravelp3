<?php
namespace App\Filament\Resources\Users\Pages;
use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Facades\Filament;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    protected function afterCreate(): void
    {
        $actor = Filament::auth()->user();
        $selectedRole = data_get($this->data, 'role');
        if ($actor?->hasRole('manager')) {
            $selectedRole = 'member';
        }
        if (filled($selectedRole)) {
            $this->record->syncRoles([$selectedRole]);
        }
    }
}