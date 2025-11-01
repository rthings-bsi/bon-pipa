<?php

namespace App\Filament\Resources\UserResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;


    protected function afterCreate(): void
    {
        // Cek apakah user yang login adalah Kasi Repro
        if (Auth::user()->hasRole('Kasi Repro')) {
            // Assign role User Repro ke user yang baru dibuat
            $this->record->assignRole('User Repro');
        }
    }
}
