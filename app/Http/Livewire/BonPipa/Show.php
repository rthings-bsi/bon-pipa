<?php

namespace App\Http\Livewire\BonPipa;

use App\Models\BonPipa;
use Livewire\Component;

class Show extends Component
{
    public BonPipa $bonPipa;

    public function mount(BonPipa $bonPipa)
    {
        $this->bonPipa = $bonPipa;
    }

    public function render()
    {
        return view('livewire.bon-pipa.show')
            ->layout('components.app-layout');
    }
}