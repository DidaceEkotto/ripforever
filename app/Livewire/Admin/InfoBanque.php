<?php

namespace App\Livewire\Admin;

use App\Models\BanqueDonnee;
use Livewire\Component;

class InfoBanque extends Component
{
    public $page;
    public function mount($page)
    {
        $this->page = $page;
    }
    public function render()
    {
        $banques = BanqueDonnee::latest()->get();
        return view('livewire.admin.info-banque',compact("banques"));
    }
}
