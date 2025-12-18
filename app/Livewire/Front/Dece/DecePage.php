<?php

namespace App\Livewire\Front\Dece;

use App\Models\Dece;
use Livewire\Component;
use Livewire\WithPagination;

class DecePage extends Component
{
    use WithPagination;

    public $date = '';
    public $search = '';

    protected $queryString = [
        'date' => ['except' => ''],
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    // Réinitialise pagination lors d’un filtre
    public function updated($property)
    {
        if (in_array($property, ['date', 'search'])) {
            $this->resetPage();
        }
    }

    public function resetFilters()
    {
        $this->reset(['date', 'search']);
        $this->resetPage();
    }

    public function render()
    {
        $deces = Dece::query()
            ->when($this->date, function ($query) {
                return $query->whereDate('date_dece', '=', date('Y-m-d', strtotime($this->date)));
            })
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('nom', 'like', "%{$this->search}%")
                      ->orWhere('prenom', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->paginate(100);

        return view('livewire.front.dece.dece-page', compact('deces'));
    }
}
