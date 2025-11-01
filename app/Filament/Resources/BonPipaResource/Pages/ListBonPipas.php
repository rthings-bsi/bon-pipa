<?php

namespace App\Filament\Resources\BonPipaResource\Pages;

use Filament\Actions;
use Maatwebsite\Excel\Excel;
use App\Exports\BonPipaExport;
use Illuminate\Contracts\View\View;
use Illuminate\Notifications\Action;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\BonPipaResource;

class ListBonPipas extends ListRecords
{
    protected static string $resource = BonPipaResource::class;

    protected function getHeaderActions(): array
    {
        /* $queryString = request()->getQueryString(); */
        /* $decodedQueryString = urldecode(request()->getQueryString()); */
        return [
            Actions\Action::make('export_all')
                ->label('Export All')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->visible(fn () => auth()->user()?->hasRole('super_admin'))
                ->action(function () {
                    $date = now()->format('Y-m-d');
                    $filename = "data_bon_pipa_{$date}.xlsx";
                    return \Maatwebsite\Excel\Facades\Excel::download(new BonPipaExport, $filename);
                }),
            Actions\CreateAction::make()->label('New Bon')->icon('heroicon-o-plus')->color('primary'),
        ];
    }
    /* public function getHeader(): ?View
    {
        $data = Actions\CreateAction::make();
        return view('filament.custom.bon-head', compact('data'));
    } */
}

