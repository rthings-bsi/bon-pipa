<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonPipa extends Model
{
    protected $table = 'bon_pipas';

    protected $fillable = [
        'tanggal',
        'user_id',
        'no_order',
        'work_center',
        'customer',
        'no_batch',
        'kode_material',
        'dia_inch',
        'diameter',
        'tebal',
        'panjang',
        'deskripsi',
        'bon_pipa',
        'pipa_terpakai',
        'sisa_pipa',
        'act_return_pipa',
        'digunakan_untuk',
        'jam_kerja',
        'jam_bon_pipa',
        'jam_penerimaan_pipa',
        'jam_penyerahan_pipa',
        'jam_pengembalian_pipa',
        'opr_repro',
        'opr_wh',
        'karu_repro',
        'karu_wh',
        'keterangan',
        'batch_details',
        'quantity',
    ];
    protected $casts = [
        'tanggal' => 'date',
        'jam_bon_pipa' => 'datetime:H:i:s',
        'jam_penerimaan_pipa' => 'datetime:H:i:s',
        'jam_penyerahan_pipa' => 'datetime:H:i:s',
        'jam_pengembalian_pipa' => 'datetime:H:i:s',
        'batch_details' => 'json',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function validasiWh()
{
    return $this->hasOne(ValidasiWh::class, 'bon_pipas_id');
}

}
