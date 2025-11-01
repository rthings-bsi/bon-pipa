<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPipa extends Model
{
    protected $table = 'data_pipas';
    protected $fillable = [
        'customer',
        'kode_material',
        'dia_inch',
        'diameter',
        'tebal',
        'panjang',
        'deskripsi',
    ];
}
