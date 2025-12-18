<?php

namespace App\Livewire\Front\Marbrerie;

use Livewire\Component;
use App\Models\Entreprise;
use Livewire\WithPagination;

class Marbreries extends Component
{
    use WithPagination;

    public $page;
    public $ville = '';
    public $search = '';

    protected $queryString = [
        'ville' => ['except' => ''],
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function mount($page)
    {
        $this->page = $page;
    }

    // Réinitialise pagination lors d’un filtre
    public function updated($property)
    {
        if (in_array($property, ['ville', 'search'])) {
            $this->resetPage();
        }
    }

    public function resetFilters()
    {
        $this->reset(['ville', 'search']);
        $this->resetPage();
    }

    public function render()
    {
        $marbreries = Entreprise::query()
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('nom', 'like', "%{$this->search}%")
                      ->orWhere('ville', 'like', "%{$this->ville}%");
                });
            })
            ->where('activite','article_funebre')
            ->latest()
            ->paginate(100);

        return view('livewire.front.marbrerie.marbreries',compact('marbreries'));
    }
}
