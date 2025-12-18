<?php

namespace App\Livewire\Front\Comparateur;

use App\Models\BanqueDonnee;
use Livewire\Component;

class ComparateurDetails extends Component
{

    public $bank;
    public function mount($bankId)
    {
        $this->bank = BanqueDonnee::with('country', 'organisme')->findOrFail($bankId);
    }
    public function render()
    {
        return view('livewire.front.comparateur.comparateur-details');
    }
}
