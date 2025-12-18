<?php

namespace App\Livewire\Front\Comparateur;

use App\Models\BanqueDonnee;
use App\Models\Country;
use Livewire\Component;
use App\Models\Organisme;
use Livewire\Attributes\Url;

class IndexComparateur extends Component
{

    #[Url]
    public $showFilters = false; // Ajout de cette propriété pour gérer l'affichage mobile

    public function toggleFilters()
    {
        $this->showFilters = !$this->showFilters;
    }

    #[Url]
    public $organisme_id = null;

    #[Url]
    public $countrie_id = null;

    #[Url]
    public $type_de_compte = [];

    // #[Url]
    // public $opening_fees_max = 50000;

    // #[Url]
    // public $monthly_fees_max = 100000;

    // #[Url]
    // public $interest_rate_max = 15;

    #[Url]
    public $application_web = false;


    #[Url]
    public $has_bank_card = false;

    #[Url]
    public $application_mobile = false;

    #[Url]
    public $service_decouvert = "non";

    #[Url]
    public $search = '';

    #[Url]
    public $cout_fonctionnement_du_compte_min = 0;

    #[Url]
    public $frais_de_fonctionnement_min = 0;

    #[Url]
    public $frais_de_dossier_min = 0;

    #[Url]
    public $deposite_minimum_min = 0;

    #[Url]
    public $interest_rate_min = 0;
    #[Url]
    public $taux_interet_compte_epargne_min = 0;

    #[Url]
    public $cout_fonctionnement_du_compte_max = 500000;
    #[Url]
    public $frais_de_fonctionnement_max = 500000;

    #[Url]
    public $deposite_minimum_max = 500000;

    #[Url]
    public $interest_rate_max = 15;
    #[Url]
    public $taux_interet_compte_epargne_max = 20;

    #[Url]
    public $frais_de_dossier_max = 50000;


    public function mount()
    {
        if (is_string($this->type_de_compte)) {
            $this->type_de_compte = json_decode($this->type_de_compte, true) ?? [];
        }
    }
    public function resetFilters()
    {
        $this->reset([
            'organisme_id',
            'countrie_id',
            'type_de_compte',
            'cout_fonctionnement_du_compte_max',
            'cout_fonctionnement_du_compte_min',
            'frais_de_fonctionnement_max',
            'frais_de_fonctionnement_min',
            'deposite_minimum_max',
            'deposite_minimum_min',
            'frais_de_dossier_max',
            'frais_de_dossier_min',
            'interest_rate_max',
            'taux_interet_compte_epargne',
            'application_web',
            'has_bank_card',
            'application_mobile',
            'search',
            'service_decouvert',
        ]);
    }

    public function updatedAccountTypes()
    {
        $this->type_de_compte = array_values($this->type_de_compte);
    }


    public function render()
    {
        $query = BanqueDonnee::query();

        if ($this->organisme_id) {
            $query->where('organisme_id', $this->organisme_id);
        }

        if ($this->countrie_id) {
            $query->where('countrie_id', $this->countrie_id);
        }

        if (!empty($this->type_de_compte)) {
            $query->where(function($q) {
                foreach ($this->type_de_compte as $type) {
                    $q->orWhereJsonContains('type_de_compte', $type);
                }
            });
        }

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }

        // $query->where('opening_fees', '<=', $this->opening_fees_max)
        //       ->where('monthly_fees', '<=', $this->monthly_fees_max)
        //       ->where('interest_rate', '<=', $this->interest_rate_max);
        $query->whereBetween('cout_fonctionnement_du_compte', [$this->cout_fonctionnement_du_compte_min, $this->cout_fonctionnement_du_compte_max])
      ->whereBetween('deposite_minimum', [$this->deposite_minimum_min, $this->deposite_minimum_max])
      ->whereBetween('taux_interet_credit', [$this->interest_rate_min, $this->interest_rate_max])
      ->whereBetween('frais_de_fonctionnement', [$this->frais_de_fonctionnement_min, $this->frais_de_fonctionnement_max])
      ->whereBetween('frais_de_dossier', [$this->frais_de_dossier_min, $this->frais_de_dossier_max])
      ->whereBetween('taux_interet_compte_epargne', [$this->taux_interet_compte_epargne_min, $this->taux_interet_compte_epargne_max])
      ->whereBetween('taux_interet_compte_epargne', [$this->interest_rate_min, $this->interest_rate_max]);
    //   ->whereBetween('taux_interet_compte_epargne', [$this->interest_rate_min, $this->interest_rate_max]);

        if ($this->application_web) {
            $query->where('application_web', true);
        }

        if ($this->has_bank_card) {
            $query->where('has_bank_card', true);
        }

        if ($this->application_mobile) {
            $query->where('application_mobile', true);
        }
        if ($this->service_decouvert) {
            $query->where('service_decouvert', "oui");
        }

        $banques = $query->get();
        $countries = Country::where("status", "1")->get();
        $organismes = Organisme::where("status", "1")->get();

        return view('livewire.front.comparateur.index-comparateur', [
            'banques' => $banques,
            'countries' => $countries,
            'organismes' => $organismes
        ]);
    }

}
