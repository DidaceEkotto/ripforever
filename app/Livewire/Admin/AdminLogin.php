<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AdminLogin extends Component
{

    public $email, $password, $remember = false;

    public function connexion_admin()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ],[
            'email.required'=>"Votre adresse email",
            'email.email'=>"Adresse email invalide",
            "password.required"=>"Votre mot de passe"
        ]);

        if (Auth::guard('admin')->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            return redirect()->route('admin.dashboard');
        }

        session()->flash('error', "Email ou mot de passe incorrect");
    }

    public function render()
    {
        return view('livewire.admin.admin-login');
    }
}
