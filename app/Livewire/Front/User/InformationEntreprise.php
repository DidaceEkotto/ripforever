<?php

namespace App\Livewire\Front\User;

use Image;
use Livewire\Component;
use App\Models\Entreprise;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class InformationEntreprise extends Component
{

    use WithFileUploads;

    public $page,$entreprise;
    public $nom;
    public $slug;
    public $type_entreprise;
    public $activite;
    public $logo;
    public $numero_cni_password;
    public $numero_registre_commerce;
    public $adresse;
    public $indicatif;
    public $telephone;
    public $email;
    public $site_web;
    public $facebook;
    public $twitter;
    public $instagram;
    public $linkedin;
    public $image_show;
    public function mount($page,$entreprise)
    {
        $this->page = $page;
        $this->entreprise = $entreprise;
        $this->nom = $entreprise->nom;
        $this->slug = $entreprise->slug;
        $this->type_entreprise = $entreprise->type_entreprise;
        $this->activite = $entreprise->activite;
        $this->image_show = $entreprise->logo;
        $this->numero_cni_password = $entreprise->numero_cni_password;
        $this->numero_registre_commerce = $entreprise->numero_registre_commerce;
        $this->adresse = $entreprise->adresse;
        $this->indicatif = $entreprise->indicatif;
        $this->telephone = $entreprise->telephone;
        $this->email = $entreprise->email;
        $this->site_web = $entreprise->site_web;
        $this->facebook = $entreprise->facebook;
        $this->twitter = $entreprise->twitter;
        $this->instagram = $entreprise->instagram;
        $this->linkedin = $entreprise->linkedin;
    }

    public function updateEntreprise()
    {
        $this->validate([
            'nom' => 'required|min:3',
            'type_entreprise' => 'required',
            'activite' => 'required|in:marbreries,article_funebre',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'numero_cni_password' => 'required|min:6|unique:entreprises,numero_cni_password,' . $this->entreprise->id,
            'numero_registre_commerce' => 'required|min:6|unique:entreprises,numero_registre_commerce,' . $this->entreprise->id,
            'adresse' => 'required',
            'telephone' => 'required|numeric|digits:9|unique:entreprises,telephone,'. $this->entreprise->id,
            'email' => 'required|email|unique:entreprises,email,'. $this->entreprise->id,
            'site_web' => 'nullable|url',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'linkedin' => 'nullable|url',
        ]);

        if($this->logo != null)
        {
            $photo = $this->logo;
            $photo_name = time() . '-logo-' . auth()->id() . '.' . $photo->getClientOriginalExtension();
            $photo_resize = Image::make($photo->getRealPath())->resize(175, 175);
            $photo_resize->save('storage/front/build/images/' . $photo_name);
        }
        $this->entreprise->update([
            'nom' => $this->nom,
            'slug' => Str::slug($this->nom),
            'type_entreprise' => $this->type_entreprise,
            'activite' => $this->activite,
            'logo' => $this->logo == null ? $this->entreprise->logo : "storage/front/build/images/{$photo_name}",
            'numero_cni_password' => $this->numero_cni_password,
            'numero_registre_commerce' => $this->numero_registre_commerce,
            'adresse' => $this->adresse,
            'telephone' => $this->telephone,
            'email' => $this->email,
            'site_web' => $this->site_web,
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
        ]);
        return redirect($this->page)->with('success', 'Entreprise mise à jour avec succès!');
    }
    public function render()
    {
        return view('livewire.front.user.information-entreprise');
    }
}
