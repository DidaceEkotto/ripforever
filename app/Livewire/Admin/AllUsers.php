<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use App\Mail\UserValidate;
use App\Models\Entreprise;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AllUsers extends Component
{

    public $page,$title;

    public function mount($page,$title)
    {
        $this->page = $page;
        $this->title = $title;
    }


    public function validateUser($id)
    {
        $user = User::find($id);
        $user->update([
            'status' => '1'
        ]);

        $entreprise = new Entreprise();
        $entreprise->user_id = $user->id;
        $entreprise->nom = $user->structure;
        $entreprise->slug = Str::slug($user->structure);
        $entreprise->telephone = $user->telephone;
        $entreprise->email = $user->email;
        $entreprise->type_entreprise = $user->type_entreprise;
        $entreprise->activite = $user->activite;
        $entreprise->save();

        Mail::to($user->email)->send(new UserValidate($user));

        return redirect($this->page)->with("success","Utilisateur validé avec succès");
    }

    public function render()
    {
        $users = User::latest()->get();
        return view('livewire.admin.all-users', compact('users'));
    }
}
