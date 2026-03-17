<?php
namespace App\Filament\Resources\Users\Pages;
use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Facades\Filament;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['role'] = $this->record->getRoleNames()->first();
        return $data;
    }
    protected function afterSave(): void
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