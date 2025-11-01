<?php

namespace App\Livewire;

use Livewire\Component;

class AuthSessionStatus extends Component
{
    public $status;

    public function mount($status = null)
    {
        $this->status = $status;
    }

    public function render()
    {
        return view('livewire.auth-session-status');
    }
}
