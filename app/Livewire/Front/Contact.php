<?php

namespace App\Livewire\Front;

use Livewire\Component;
use Illuminate\Support\Facades\Mail;

class Contact extends Component
{
    public $page;
    public $nom,$prenom,$telephone,$email,$objet,$message;

    public function mount($page)
    {
        $this->page = $page;
    }

    public function sendContact()
    {
        $this->validate([
            'nom' => 'required|min:2',
            'prenom' => 'nullable|min:2',
            //'telephone' => 'required|min:9|',
            'email' => 'required|email',
            'objet' => 'required',
            'message' => 'required|min:10',
        ],[
            'nom.required' => 'Veuillez saisir votre nom',
            'nom.min' => '2 caractères minimum',
            'prenom.min' => '2 caractères minimum',
            // 'telephone.required' => 'Veuillez saisir votre numéro de téléphone',
            // 'telephone.min' => '10 caractères minimum',
            'email.required' => 'Veuillez saisir votre email',
            'email.email' => 'Veuillez saisir un email valide',
            'objet.required' => 'Veuillez saisir l\'objet de votre message',
            'message.required' => 'Veuillez saisir votre message',
            'message.min' => '10 caractères minimum',
        ]);

        $data["titre"] = "Contact pour  ". $this->objet;
        $data["nom"] = $this->nom;
        $data["prenom"] = $this->prenom;
        // $data['telephone'] = $this->telephone;
        $data["objet"] =  $this->objet;
        $data['email'] = $this->email;
        $data['email_send'] = "contacts.jamafinance@gmail.com";
        // $data['indicatif'] = "+237";
        $data['message'] = $this->message;

        Mail::send('emails.send_contact', $data, function ($message) use ($data) {
            $message->to($data["email_send"], $data["email_send"])
                    ->subject($data["titre"]);
        });

        return redirect($this->page)->with("success", "Message envoyer avec succès");
    }

    public function render()
    {
        return view('livewire.front.contact');
    }
}
