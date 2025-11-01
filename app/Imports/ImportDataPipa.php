<?php

namespace App\Imports;

use App\Models\DataPipa;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportDataPipa implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new DataPipa([
            'customer' => $row[0],
            'kode_material' => $row[1],
            'dia_inch' => $row[2],
            'diameter' => $row[3],
            'tebal' => $row[4],
            'panjang' => $row[5],
            'deskripsi' => $row[6],
        ]);
    }
}
