<?php

namespace App\Filament\Resources\ValidasiWhResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\ValidasiWhResource;

class EditValidasiWh extends EditRecord
{
    protected static string $resource = ValidasiWhResource::class;
    
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['user_id'] = Auth::id(); // User yang login saat ini
        return $data;
    }
}
