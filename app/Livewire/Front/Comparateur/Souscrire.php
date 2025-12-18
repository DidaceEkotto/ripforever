<?php

namespace App\Livewire\Front\Comparateur;

use Livewire\Component;
use Illuminate\Support\Facades\Mail;

class Souscrire extends Component
{

    public $page,$banque;
    public $nom,$telephone,$email,$localisation,$type_produit;
    public function mount($page,$banque)
    {
        $this->page = $page;
        $this->banque = $banque;
    }

    public function sendSouscription()
    {
        $this->validate([
            "nom"=>"required|min:2",
            "telephone"=>"required|min:9",
            "email"=>"required|email",
            "localisation"=>"required|min:3",
            "type_produit"=>"required"
        ],[
            "nom.required"=>"Votre nom",
            "nom.min"=>"Deux caractères minimum",
            "telephone.required"=>"Votre téléphone",
            "telephone.min"=>"Neuf (09) chiffres minimum",
            "email.required"=>"Votre adresse email",
            "telephone.email"=>"Email incorect",
            "localisation.required"=>"Votre localisation",
            "localisation.min"=>"Trois (03) caractères minimum",
            "type_produit.required"=>"choisir un type de produit"
        ]);

        $data["titre"] = "Souscrire à ". $this->banque->name;
        $data["nom"] = $this->nom;
        $data['banque'] = $this->banque->name;
        $data["localisation"] =  $this->localisation;
        $data["type_produit"] =  $this->type_produit;
        $data['email'] = $this->email;
        $data['email_send'] = "contacts.jamafinance@gmail.com";
        $data['indicatif'] = "+237";
        $data['telephone'] = $this->telephone;

        Mail::send('emails.send_souscription', $data, function ($message) use ($data) {
            $message->to($data["email_send"], $data["email_send"])
                    ->subject($data["titre"]);
        });

        return redirect($this->page)->with("success", "Souscription envoyer avec succès");
    }
    public function render()
    {
        return view('livewire.front.comparateur.souscrire');
    }
}
