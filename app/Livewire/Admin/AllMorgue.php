<?php

namespace App\Livewire\Admin;

use Image;
use App\Models\Morgue;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class AllMorgue extends Component
{
    use WithFileUploads;
    public $page,$nom,$logo,$telephone,$adresse,$ville,$description,$heure_ouverture,$heure_fermeture;
    public $title;

    public $nom_edit,$logo_edit,$telephone_edit,$adresse_edit,$ville_edit,$description_edit,$heure_ouverture_edit,$heure_fermeture_edit;
    public $morgue,$idMorgue;
    public function mount($page, $title)
    {
        $this->page = $page;
        $this->title = $title;
    }

    public function store()
    {
        $this->validate([
            "nom"=>"required|min:2|unique:morgues,nom",
            "logo"=>"required|mimes:jpg,jpeg,png,webp|image|max:2999",
            "telephone"=>"required|numeric|min:9",
            "adresse"=>"required|min:9",
            "ville"=>"required",
            "description"=>"nullable|min:10",
            "heure_ouverture"=>"required",
            "heure_fermeture"=>"required"
        ],[
            "nom.required"=>"Le nom est obligatoire",
            "nom.min"=>"Le nom doit contenir au moins 2 caractères",
            "nom.unique"=>"Le nom est deja utilise",
            "logo.required"=>"Le logo est obligatoire",
            "logo.mimes"=>"Le logo doit etre au format jpg,jpeg,png,webp",
            "logo.image"=>"Le logo doit etre une image",
            "logo.max"=>"Le logo doit etre inferieur a 2Mo",
            "telephone.required"=>"Le telephone est obligatoire",
            "telephone.numeric"=>"Le telephone doit etre un numero",
            "telephone.min"=>"Le telephone doit contenir au moins 9 caracteres",
            "adresse.required"=>"L'adresse est obligatoire",
            "adresse.min"=>"L'adresse doit contenir au moins 9 caracteres",
            "ville.required"=>"La ville est obligatoire",
            "description.min"=>"La description doit contenir au moins 10 caracteres",
            "heure_ouverture.required"=>"L'heure d'ouverture est obligatoire",
            "heure_fermeture.required"=>"L'heure de fermeture est obligatoire"
        ]);


        $image_name = time() . '-' . Auth::guard('admin')->id() . '.' . $this->logo->extension();
        $path = public_path('storage/front/build/images/' . $image_name);
        $img = Image::make($this->logo->getRealPath());
        $img->save($path);

        $morgue = new Morgue();
        $morgue->identifiant = uniqid();
        $morgue->admin_id = Auth::guard('admin')->id();
        $morgue->nom = $this->nom;
        $morgue->slug = Str::slug($this->nom);
        $morgue->logo = 'storage/front/build/images/' . $image_name;
        $morgue->telephone = $this->telephone;
        $morgue->adresse = $this->adresse;
        $morgue->description = $this->description;
        $morgue->ville = $this->ville;
        $morgue->heure_ouverture = $this->heure_ouverture;
        $morgue->heure_fermeture = $this->heure_fermeture;
        $morgue->status = "1";
        $morgue->save();

        return redirect()->route('admin.morgue.index')->with("success", "Morgue ajouter avec succès");
    }

    public function showMorgue($id)
    {
        $this->morgue = Morgue::find($id);
        $this->idMorgue = $id;

        $this->nom_edit = $this->morgue->nom;
        $this->logo_edit = $this->morgue->logo;
        $this->telephone_edit = $this->morgue->telephone;
        $this->adresse_edit = $this->morgue->adresse;
        $this->ville_edit = $this->morgue->ville;
        $this->description_edit = $this->morgue->description;
        $this->heure_ouverture_edit = $this->morgue->heure_ouverture;
        $this->heure_fermeture_edit = $this->morgue->heure_fermeture;
    }

    public function editeMorgue()
    {
        $this->validate([
            "nom_edit"=>"required|min:2|unique:morgues,nom,".$this->idMorgue,
            "logo_edit"=>"nullable|mimes:jpg,jpeg,png,webp|image|max:2999",
            "telephone_edit"=>"required|numeric|min:9|unique:morgues,telephone,".$this->idMorgue,
            "adresse_edit"=>"required|min:9",
            "ville_edit"=>"required",
            "description_edit"=>"nullable|min:10",
            "heure_ouverture_edit"=>"required",
            "heure_fermeture_edit"=>"required"
        ],[
            "nom_edit.required"=>"Le nom est obligatoire",
            "nom_edit.min"=>"Le nom doit contenir au moins 2 caractères",
            "nom_edit.unique"=>"Le nom est deja utilise",
            "logo_edit.required"=>"Le logo est obligatoire",
            "logo_edit.mimes"=>"Le logo doit etre au format jpg,jpeg,png,webp",
            "logo_edit.image"=>"Le logo doit etre une image",
            "logo_edit.max"=>"Le logo doit etre inferieur a 2Mo",
            "telephone_edit.required"=>"Le telephone est obligatoire",
            "telephone_edit.numeric"=>"Le telephone doit etre un numero",
            "telephone_edit.min"=>"Le telephone doit contenir au moins 9 caracteres",
            "adresse_edit.required"=>"L'adresse est obligatoire",
            "adresse_edit.min"=>"L'adresse doit contenir au moins 9 caracteres",
            "ville_edit.required"=>"La ville est obligatoire",
            "description_edit.min"=>"La description doit contenir au moins 10 caracteres",
            "heure_ouverture_edit.required"=>"L'heure d'ouverture est obligatoire",
            "heure_fermeture_edit.required"=>"L'heure de fermeture est obligatoire"
        ]);

        if ($this->logo_edit) {
            $image_name = time() . '-' . Auth::guard('admin')->id() . '.' . $this->logo_edit->extension();
            $path = public_path('storage/front/build/images/' . $image_name);
            $img = Image::make($this->logo_edit->getRealPath());
            $img->save($path);
            $this->morgue->logo = 'storage/front/build/images/' . $image_name;
        }

        $this->morgue->nom = $this->nom_edit;
        $this->morgue->slug = Str::slug($this->nom_edit);
        $this->morgue->logo = 'storage/front/build/images/' . $image_name;
        $this->morgue->telephone = $this->telephone_edit;
        $this->morgue->adresse = $this->adresse_edit;
        $this->morgue->description = $this->description_edit;
        $this->morgue->ville = $this->ville_edit;
        $this->morgue->heure_ouverture = $this->heure_ouverture_edit;
        $this->morgue->heure_fermeture = $this->heure_fermeture_edit;
        $this->morgue->save();

        return redirect()->route('admin.morgue.index')->with("success", "Morgue editer avec succès");
    }
    public function render()
    {
        return view('livewire.admin.all-morgue');
    }
}
