<?php

namespace App\Models;

use App\Models\BonPipa;
use Illuminate\Database\Eloquent\Model;

class ValidasiWh extends Model
{
    protected $table = 'validasi_wh';

    protected $fillable = [
        'user_id',
        'bon_pipas_id',
        'jam_penyerahan_pipa',
        'jam_pengembalian_pipa',
        'act_return_pipa',
        'karu_wh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_bon_pipa' => 'datetime:H:i:s',
        'jam_penerimaan_pipa' => 'datetime:H:i:s',
        'jam_penyerahan_pipa' => 'datetime:H:i:s',
        'jam_pengembalian_pipa' => 'datetime:H:i:s',
        'act_return_pipa' => 'array',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function bonPipa()
{
    return $this->belongsTo(BonPipa::class, 'bon_pipas_id'); // sesuai dengan nama kolom FK
}

}
