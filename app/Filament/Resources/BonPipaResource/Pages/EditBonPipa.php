<?php

namespace App\Filament\Resources\BonPipaResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\BonPipaResource;

class EditBonPipa extends EditRecord
{
    protected static string $resource = BonPipaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure batch_details is always an array for the form
        if (isset($data['batch_details']) && is_string($data['batch_details'])) {
            $decoded = json_decode($data['batch_details'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $data['batch_details'] = $decoded;
            }
        }
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['user_id'] = Auth::id();

        // Ensure batch_details is always an array before save
        if (isset($data['batch_details']) && is_string($data['batch_details'])) {
            $decoded = json_decode($data['batch_details'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $data['batch_details'] = $decoded;
            }
        }

        return $data;
    }
}
