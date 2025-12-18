<?php

namespace App\Livewire\Front\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserPassword extends Component
{

    public $page;
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function mount($page)
    {
        $this->page = $page;
    }

        protected function rules()
    {
        return [
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ];
    }

    protected $messages = [
        'current_password.required' => 'Veuillez saisir votre ancien mot de passe.',
        'new_password.required' => 'Veuillez saisir un nouveau mot de passe.',
        'new_password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        'new_password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
    ];

    public function resetPassword()
    {
        $this->validate();

        $user = Auth::user();

        // Vérification de l’ancien mot de passe
        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'Ancien mot de passe incorrect.');
            return;
        }

        // Mise à jour du mot de passe
        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        // Reset des champs
        $this->reset([
            'current_password',
            'new_password',
            'new_password_confirmation',
        ]);

        return redirect($this->page)->with('success', 'Mot de passe modifié avec succès.');
    }

    public function render()
    {
        return view('livewire.front.user.user-password');
    }
}
