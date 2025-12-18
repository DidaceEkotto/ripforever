<?php

namespace App\Livewire\Admin;

use App\Models\BankData;
use Livewire\Component;

class BanqueData extends Component
{

    public $page;
    public function mount($page)
    {
        $this->page = $page;
    }
    public function render()
    {
        $banques = BankData::all();
        return view('livewire.admin.banque-data',compact('banques'));
    }
}
