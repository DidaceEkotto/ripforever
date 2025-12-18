<?php

namespace App\Livewire\Front\Comparateur;

use Livewire\Component;
use App\Models\BankData;
use App\Models\Country;
use App\Models\Organisme;
use Livewire\Attributes\Url;

class HomePage extends Component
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
    public $account_types = [];

    // #[Url]
    // public $opening_fees_max = 50000;

    // #[Url]
    // public $monthly_fees_max = 100000;

    // #[Url]
    // public $interest_rate_max = 15;

    #[Url]
    public $has_mobile_app = false;


    #[Url]
    public $has_bank_card = false;

    #[Url]
    public $has_mobile_payment = false;

    #[Url]
    public $search = '';

    #[Url]

    //nouvelle modification
    public $opening_fees_min = 0;

    #[Url]
    public $monthly_fees_min = 0;

    #[Url]
    public $interest_rate_min = 0;

    #[Url]
    public $opening_fees_max = 50000;

    #[Url]
    public $monthly_fees_max = 100000;

    #[Url]
    public $interest_rate_max = 15;


    public function mount()
    {
        if (is_string($this->account_types)) {
            $this->account_types = json_decode($this->account_types, true) ?? [];
        }
    }

    public function render()
    {
        $query = BankData::query();

        if ($this->organisme_id) {
            $query->where('organisme_id', $this->organisme_id);
        }

        if ($this->countrie_id) {
            $query->where('countrie_id', $this->countrie_id);
        }

        if (!empty($this->account_types)) {
            $query->where(function($q) {
                foreach ($this->account_types as $type) {
                    $q->orWhereJsonContains('account_types', $type);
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
        $query->whereBetween('opening_fees', [$this->opening_fees_min, $this->opening_fees_max])
      ->whereBetween('monthly_fees', [$this->monthly_fees_min, $this->monthly_fees_max])
      ->whereBetween('interest_rate', [$this->interest_rate_min, $this->interest_rate_max]);

        if ($this->has_mobile_app) {
            $query->where('has_mobile_app', true);
        }

        if ($this->has_bank_card) {
            $query->where('has_bank_card', true);
        }

        if ($this->has_mobile_payment) {
            $query->where('has_mobile_payment', true);
        }

        $banques = $query->get();
        $countries = Country::all();
        $organismes = Organisme::all();

        return view('livewire.front.comparateur.home-page', [
            'banques' => $banques,
            'countries' => $countries,
            'organismes' => $organismes
        ]);
    }

    public function resetFilters()
    {
        $this->reset([
            'organisme_id',
            'countrie_id',
            'account_types',
            'opening_fees_max',
            'monthly_fees_max',
            'interest_rate_max',
            'has_mobile_app',
            'has_bank_card',
            'has_mobile_payment',
            'search'
        ]);
    }

    public function updatedAccountTypes()
    {
        $this->account_types = array_values($this->account_types);
    }
}
