<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class ListeAdmin extends Component
{

    public $admins,$title2,$page;

    public function mount($admins,$title2,$page)
    {
        $this->admins = $admins;
        $this->title2 = $title2;
        $this->page = $page;

    }
    
    public function render()
    {
        return view('livewire.admin.liste-admin');
    }
}
