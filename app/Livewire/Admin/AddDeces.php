<?php

namespace App\Livewire\Admin;

use Image;
use App\Models\Dece;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AddDeces extends Component
{
    use WithFileUploads;

    public $trixId;

    public $nom = '';
    public $prenom = '';
    public $genre = '';
    public $age = '';
    public $date_naissance = '';
    public $date_dece = '';
    public $cause_deces = '';
    public $lieux_deces = '';
    public $content = '';
    public $photo;

    public function mount()
    {
        $this->trixId = 'trix-' . Str::random(8);
    }


    public function save()
    {
        $this->validate([
            'nom'          => 'required|min:2',
            'prenom'       => 'nullable|min:2',
            'genre'        => 'required|in:Masculin,Féminin',
            'age'          => 'required|numeric',
            'photo'        => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:3000',
            'date_naissance' => 'required|date|before:date_dece',
            'date_dece'    => 'required|date|after:date_naissance',
            'cause_deces'  => 'required|min:10',
            'content'      => 'required|min:50',
        ]);

        // Upload photo
        $image_name = time() . '-' . Auth::guard('admin')->id() . '.' . $this->photo->extension();
        $path = public_path('storage/front/build/images/' . $image_name);

        $img = Image::make($this->photo->getRealPath())->fit(800, 800);
        $img->save($path);

        Dece::create([
            'identifiant'   => 'd-' . rand(1000, 999999),
            'admin_id'      => Auth::guard('admin')->id(),
            'nom'           => $this->nom,
            'prenom'        => $this->prenom,
            'genre'         => $this->genre,
            'age'           => $this->age,
            'date_naissance'=> $this->date_naissance,
            'date_dece'     => $this->date_dece,
            'cause_deces'   => $this->cause_deces,
            'lieux_deces'   => $this->lieux_deces,
            'description'   => $this->content,
            'photo'         => 'storage/front/build/images/' . $image_name,
            'status'        => 1,
        ]);

        return redirect()->route('admin.dece.index')
                         ->with('success', 'Décès ajouté avec succès');
    }


    public function render()
    {
        return view('livewire.admin.add-deces');
    }
}
