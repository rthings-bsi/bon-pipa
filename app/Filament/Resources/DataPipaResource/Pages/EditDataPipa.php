<?php

namespace App\Filament\Resources\DataPipaResource\Pages;

use App\Filament\Resources\DataPipaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDataPipa extends EditRecord
{
    protected static string $resource = DataPipaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
