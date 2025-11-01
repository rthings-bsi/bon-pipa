<?php

namespace App\Filament\Resources\ValidasiWhResource\Pages;

use App\Filament\Resources\ValidasiWhResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListValidasiWhs extends ListRecords
{
    protected static string $resource = ValidasiWhResource::class;

    protected function getHeaderActions(): array
    {
        return [
            /* Actions\CreateAction::make(), */
        ];
    }
}
