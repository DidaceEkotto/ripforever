<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Temoignage;

class TemoignageDece extends Component
{

    public $page, $dece;
    public $nom, $prenom, $email, $pays, $temoignage;

    public $temoignages; // ← Pour stocker les témoignages

    public function mount($page, $dece)
    {
        $this->page = $page;
        $this->dece = $dece;
        $this->getAllTemoignage();
    }

    public function getAllTemoignage()
    {
        $this->temoignages = Temoignage::latest()->get();
    }

    public function addTemoignage()
    {
        $this->validate([
            "nom"         => "required|min:2",
            "prenom"      => "nullable|min:2",
            "pays"        => "required",
            "temoignage"  => "required|min:3",
        ],[
            "nom.required"         => "Votre nom est obligatoire",
            "nom.min"              => "Le nom doit contenir au moins deux caractères",
            "prenom.min"           => "Le prénom doit contenir au moins deux caractères",
            "pays.required"        => "Veuillez choisir un pays",
            "temoignage.required"  => "Veuillez saisir votre témoignage",
            "temoignage.min"       => "Le témoignage doit contenir au moins trois caractères",
        ]);

        Temoignage::create([
            "dece_id"    => $this->dece->id,
            "identifiant" => uniqid(),
            "nom"        => $this->nom,
            "prenom"     => $this->prenom,
            "pays"       => $this->pays,
            "temoignage" => $this->temoignage,
            "status"     => "1"
        ]);

        // 🔄 Réinitialisation propre
        $this->reset(['nom','prenom','pays','temoignage']);

        // 🔄 Recharger la liste
        $this->getAllTemoignage();

        // 🌟 Message flash Livewire
        session()->flash('success', "Témoignage publié avec succès");
    }

    public function render()
    {
        return view('livewire.front.temoignage-dece',[ 'temoignages' => $this->temoignages]);
    }
}
