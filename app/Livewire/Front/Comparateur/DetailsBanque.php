<?php

namespace App\Livewire\Front\Comparateur;

use Livewire\Component;
use App\Models\BankData;

class DetailsBanque extends Component
{

    public $bank;
    public function mount($bankId)
    {
        $this->bank = BankData::with('country', 'organisme')->findOrFail($bankId);
    }

    public function render()
    {
        return view('livewire.front.comparateur.details-banque');
    }
}
