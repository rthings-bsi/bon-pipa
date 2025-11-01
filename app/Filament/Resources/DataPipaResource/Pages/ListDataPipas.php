<?php

namespace App\Filament\Resources\DataPipaResource\Pages;

use Filament\Actions;
use App\Models\DataPipa;
use App\Imports\ImportDataPipa;
use Dflydev\DotAccessData\Data;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\DataPipaResource;

class ListDataPipas extends ListRecords
{
    protected static string $resource = DataPipaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getHeader(): ?View
    {
        $data = Actions\CreateAction::make();
        return view ('filament.custom.upload-file', compact('data'));
    }

    public $file = '';

    public function save(){
        if($this->file != ''){
            Excel::import(new ImportDataPipa, $this->file);
        }
        /* DataPipa::create([
            'customer' => 'PT. SPINDO',
            'kode_material' => 'A106',
            'dia_inch' => '1',
            'diameter' => '33.4',
            'tebal' => '3.38',
            'panjang' => '6',
            'deskripsi' => 'Pipa Seamless'
            ]);*/

    }
}
