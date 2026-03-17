<?php
namespace App\Filament\Resources\Tasks\Pages;
use App\Filament\Resources\Tasks\TaskResource;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Resources\Pages\EditRecord;
class EditTask extends EditRecord
{
    protected static string $resource = TaskResource::class;
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = Filament::auth()->user();
        if ($user?->hasRole('member')) {
            return [
                'status' => $data['status'] ?? $this->record->status,
            ];
        }
        return $data;
    }
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
