<?php

namespace App\Livewire\Front\Components;

use App\Models\ContactezPompe;
use Livewire\Component;

class ContactPompe extends Component
{

    public $user,$produit,$page,$entreprise,$type;
    public $nom,$prenom,$sujet,$telephone,$message,$email;
    public function mount($user,$produit,$page,$entreprise,$type)
    {
        $this->page = $page;
        $this->produit = $produit;
        $this->user = $user;
        $this->entreprise = $entreprise;
        $this->sujet = $produit->nom;
        $this->type = $type;
    }

    public function sendMessage()
    {
        $this->validate([
            "nom"=>"required|min:2",
            "prenom"=>"nullable|min:2",
            "email"=>"required|email",
            "telephone"=>"required|string|min:9",
            "message"=>"required|min:2"
        ],[
            "nom.required"=>"Votre nom",
            "nom.min"=>"Le nom doit avoir maximum 2 caractères",
            "prenom.min"=>"Le prenom doit avoir maximum 2 caractères",
            "email.required"=>"Votre email",
            "email.email"=>"Email invalide",
            "telephone.required"=>"Votre téléphone",
            "telephone.string"=>"Format incorrect",
            "telephone.min"=>"Neuf (02) chiffres minimum",
            "message.required"=>"Votre message",
            "message.min"=>"Message trop ourt Neuf (02) caractères minimum"
        ]);

        $message = new ContactezPompe();
        $message->user_id = $this->user->id;
        $message->entreprise_id = $this->entreprise->id;
        $message->nom = $this->nom;
        $message->prenom = $this->prenom;
        $message->telephone = $this->telephone;
        $message->email = $this->email;
        $message->message = $this->message;
        $message->type = $this->type;
        $message->save();
        return redirect($this->page)->with("success", "Message envoyer avec succès");
    }
    public function render()
    {
        return view('livewire.front.components.contact-pompe');
    }
}
