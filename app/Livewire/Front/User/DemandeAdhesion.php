<?php

namespace App\Livewire\Front\User;

use App\Models\User;
use Livewire\Component;
use App\Mail\DemandeAdhesionEnvoyer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemandeAdhesion as MailDemandeAdhesion;

class DemandeAdhesion extends Component
{
    public $step = 1;

    public $nom, $prenom, $structure, $date_naissance, $email;
    public $indicatif = '237', $telephone, $ville, $quartier;

    // ------------------------------------
    //  VALIDATION DES ÉTAPES
    // ------------------------------------

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate([
                'nom'    => 'required|string|max:60',
                'prenom' => 'required|string|max:60',
            ]);
        }

        if ($this->step === 2) {
            $this->validate([
                'structure' => 'required|string|max:120',
                'email'     => 'required|email|max:120',
            ]);
        }

        if ($this->step === 3) {
            $this->validate([
                'date_naissance' => 'required|date|before:today',
                'indicatif'      => 'required|string|max:5',
                'telephone'      => 'required|numeric|digits_between:8,15',
                'ville'          => 'required|string|max:60',
                'quartier'       => 'required|string|max:120',
            ]);
        }

        $this->step++;
    }

    public function previousStep()
    {
        $this->step--;
    }

    // ------------------------------------
    //  SUBMIT FINAL
    // ------------------------------------

    public function submit()
    {
        // Validation finale
        $this->validate([
            'nom'            => 'required|string|max:60',
            'prenom'         => 'required|string|max:60',
            'structure'      => 'required|string|max:120',
            'date_naissance' => 'required|date|before:today',
            'email'          => 'required|email|max:120',
            'indicatif'      => 'required|string|max:5',
            'telephone'      => 'required|numeric|digits_between:8,15',
            'ville'          => 'required|string|max:60',
            'quartier'       => 'required|string|max:120',
        ]);

        // Enregistrement
        $user = new User();
        $user->identifiant = uniqid();
        $user->name = $this->nom;
        $user->prenom = $this->prenom;
        $user->structure = $this->structure;
        $user->date_naissance = date('d/m/Y', strtotime($this->date_naissance));
        $user->email = $this->email;
        $user->indicatif = $this->indicatif;
        $user->telephone = $this->telephone;
        $user->ville = $this->ville;
        $user->quartier = $this->quartier;
        $user->password = Hash::make("000000");
        $user->status = "0";
        $user->save();

        // EMAILS
        Mail::to($user->email)->send(new MailDemandeAdhesion($user));
        Mail::to($user->email)->send(new DemandeAdhesionEnvoyer($user));

        return redirect()
            ->route('user.demande_envoyer', ['identifiant' => $user->identifiant])
            ->with("success", 'Votre demande a bien été enregistrée. Un e-mail vous a été envoyé.');
    }


    public function render()
    {
        return view('livewire.front.user.demande-adhesion');
    }

}
