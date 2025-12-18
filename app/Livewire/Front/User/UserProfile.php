<?php

namespace App\Livewire\Front\User;

use Livewire\Component;
use Image;
use Livewire\WithFileUploads;

class UserProfile extends Component
{
    use WithFileUploads;
    public $page,$user;
    public $name,$prenom,$email,$sexe,$date_naissance,$telephone,$photo,$image_show;
    public $structure;

    public function mount($page,$user)
    {
        $this->page = $page;
        $this->user = $user;
        $this->name = $user->name;
        $this->prenom = $user->prenom;
        $this->email = $user->email;
        $this->sexe = $user->sexe;
        $this->date_naissance = $user->date_naissance;
        $this->telephone = $user->telephone;
        $this->structure = $user->structure;
        $this->image_show = $user->photo;
    }

    public function updateProfile()
    {

        $this->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            //'sexe' => 'required|string|max:255',
            //'date_naissance' => 'required|date',
            'telephone' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ],[
            'name.required' => 'Le nom est obligatoire',
            'prenom.required' => 'Le prénom est obligatoire',
            'email.required' => 'L\'email est obligatoire',
            //'sexe.required' => 'Le sexe est obligatoire',
            //'date_naissance.required' => 'La date de naissance est obligatoire',
            'telephone.required' => 'Le téléphone est obligatoire',
            'photo.required' => 'La photo est obligatoire',
        ]);


        if($this->photo != null)
        {
            $photo = $this->photo;
            $photo_name = time() . '-photo-' . auth()->id() . '.' . $photo->getClientOriginalExtension();
            $photo_resize = Image::make($photo->getRealPath())->resize(175, 175);
            $photo_resize->save('storage/front/build/images/' . $photo_name);
        }


        $this->user->update([
            "photo" => $this->photo == null ? $this->image_show : "storage/front/build/images/{$photo_name}",
            "name" => $this->name,
            "prenom" => $this->prenom,
            "email" => $this->email,
            "sexe" => $this->sexe,
            "date_naissance" => $this->date_naissance,
            "telephone" => $this->telephone,
        ]);

        return redirect($this->page)->with("success", "Profile modifier avec succès.");
    }

    public function render()
    {
        return view('livewire.front.user.user-profile');
    }
}
