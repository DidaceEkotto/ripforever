<?php

namespace App\Livewire\Admin;

use Image;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class EditeMorgue extends Component
{

    use WithFileUploads;
    public $page,$nom,$logo,$telephone,$adresse,$ville,$description;
    public $title,$image_edite,$morgue;
    public function mount($page, $title, $morgue)
    {
        $this->page = $page;
        $this->title = $title;
        $this->morgue = $morgue;
        $this->nom = $this->morgue->nom;
        $this->logo = $this->morgue->logo;
        $this->telephone = $this->morgue->telephone;
        $this->adresse = $this->morgue->adresse;
        $this->ville = $this->morgue->ville;
        $this->description = $this->morgue->description;
    }

    public function edite()
    {
        $this->validate([
            "nom"=>"required|min:2|unique:morgues,nom,".$this->morgue->id,
            "image_edite"=>"nullable|mimes:jpg,jpeg,png,webp|image|max:2999",
            "telephone"=>"required|numeric|min:9",
            "adresse"=>"required|min:9",
            "ville"=>"required",
            "description"=>"nullable|min:10"
        ]);

        if($this->image_edite)
        {
            $image_name = time() . '-' . Auth::guard('admin')->id() . '.' . $this->image_edite->extension();
            $path = public_path('storage/front/build/images/' . $image_name);
            $img = Image::make($this->image_edite->getRealPath());
            $img->save($path);

            $this->morgue->update([
                "nom" => $this->nom,
                "slug" => Str::slug($this->nom),
                "logo" => 'storage/front/build/images/' . $image_name,
                "telephone" => $this->telephone,
                "adresse" => $this->adresse,
                "description" => $this->description,
                "ville" => $this->ville,
            ]);
        }
        else
        {
            $this->morgue->update([
                "nom" => $this->nom,
                "slug" => Str::slug($this->nom),
                "telephone" => $this->telephone,
                "adresse" => $this->adresse,
                "description" => $this->description,
                "ville" => $this->ville,
            ]);
        }

        return redirect()->route('admin.morgue.index')->with("success", "Morgue modifier avec succès");
    }

    public function deleMorque()
    {
        $this->morgue->delete();
        return redirect()->route('admin.morgue.index')->with("success", "Morgue supprimer avec succès");
    }

    public function render()
    {
        return view('livewire.admin.edite-morgue');
    }
}
