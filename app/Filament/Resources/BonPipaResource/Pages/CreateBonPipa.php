<?php

namespace App\Filament\Resources\BonPipaResource\Pages;

use Filament\Actions;
use Illuminate\Container\Attributes\Auth;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\BonPipaResource;

class CreateBonPipa extends CreateRecord
{
    protected static string $resource = BonPipaResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
{
    $data['user_id'] = Auth::id();
    return $data;
}
}
