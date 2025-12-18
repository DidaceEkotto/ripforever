<?php

namespace App\Livewire\Front\User;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserLogin extends Component
{
    public $telephone,$password,$indicatif;

    public function login()
    {
        $this->validate([
            "telephone"=>"required|numeric|min_digits:9|max_digits:15",
            "password"=>"required",
        ],[
            "telephone.required"=>"Le numéro de téléphone est obligatoire",
            "telephone.min_digits"=>"Le numéro de téléphone est invalide",
            "telephone.max_digits"=>"Le numéro de téléphone est invalide",
            "password.required"=>"Le mot de passe est obligatoire",
        ]);

        $user = User::where('telephone', $this->telephone)->where('status', '1')->first();

        if($user){
            if(Hash::check($this->password, $user->password)){
                Auth::login($user);
                return redirect()->route('user.dashboard');
            }else{
                return redirect()->back()->with('error', 'Téléphone ou mot de passe incorrect');
            }

        }else{
            return redirect()->back()->with('error', 'Téléphone ou mot de passe incorrect');
        }
    }
    public function render()
    {
        return view('livewire.front.user.user-login');
    }
}
