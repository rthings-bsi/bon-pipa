<?php

namespace App\Observers;

use App\Models\BonPipa;
use App\Models\ValidasiWh;

class BonPipaObserver
{
    /**
     * Handle the BonPipa "created" event.
     */
    public function created(BonPipa $bonPipa): void
    {
        ValidasiWh::create([
            'bon_pipas_id' => $bonPipa->id,
            'user_id' => $bonPipa->user_id,
            // tambahkan kolom default lain jika perlu
        ]);
    }
}
