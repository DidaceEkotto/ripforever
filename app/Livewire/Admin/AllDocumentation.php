<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class AllDocumentation extends Component
{

    public $documentations, $page,$title;

    public function mount($documentations,$page,$title)
    {
        $this->documentations = $documentations;
        $this->page = $page;
        $this->title = $title;
    }

    public function render()
    {
        return view('livewire.admin.all-documentation');
    }
}
