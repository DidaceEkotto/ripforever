<?php

namespace App\Livewire\Front\Aides;

use App\Models\Aide;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class AidesPage extends Component
{
    public string $category = ''; // Valeur du select

    // Permet de récupérer le paramètre depuis l'URL au chargement
    protected $queryString = [
        'category' => ['except' => '', 'as' => 'category'],
    ];

    // Réagit en temps réel quand on change la catégorie
    public function updatedCategory($value)
    {
        $this->category = $value;
    }

    public function render()
    {
        $query = Aide::query();

        if ($this->category !== '') {
            $query->where('type', $this->category);
        }

        $aides = $query->where('status', '1') // je suppose que 1 = publié
                       ->latest()
                       ->get();

        return view('livewire.front.aides.aides-page', [
            'aides' => $aides
        ]);
    }
}
