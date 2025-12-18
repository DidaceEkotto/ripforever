<?php

namespace App\Livewire\Admin;

use Image;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class EditeDece extends Component
{

    use WithFileUploads;
    public $page,$dece,$title;
    public $nom = '';
    public $prenom = '';
    public $genre = '';
    public $age = '';
    public $date_naissance = '';
    public $date_dece = '';
    public $cause_deces = '';
    public $lieux_deces = '';
    public $content = '';
    public $photo,$photo_edite;
    public $photo_show;
    public $trixId;


    public function mount($page,$dece,$title)
    {
        $this->title = $title;
        $this->dece = $dece;
        $this->page = $page;
        $this->trixId = 'trix-' . Str::random(8);
        $this->nom = $this->dece->nom;
        $this->prenom = $this->dece->prenom;
        $this->genre = $this->dece->genre;
        $this->age = $this->dece->age;
        $this->date_naissance = $this->dece->date_naissance;
        $this->date_dece = $this->dece->date_dece;
        $this->cause_deces = $this->dece->cause_deces;
        $this->lieux_deces = $this->dece->lieux_deces;
        $this->content = $this->dece->description;
        $this->photo_show = $this->dece->photo;
    }

    public function editeDece()
    {
        $this->validate([
            'nom'          => 'required|min:2',
            'prenom'       => 'nullable|min:2',
            'genre'        => 'required|in:Masculin,Féminin',
            'age'          => 'required|numeric',
            'photo_edite'        => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3000',
            'date_naissance' => 'required|date|before:date_dece',
            'date_dece'    => 'required|date|after:date_naissance',
            'cause_deces'  => 'required|min:10',
            'content'      => 'required|min:50',
        ]);

        if($this->photo_edite)
        {
            // Upload photo
            $image_name = time() . '-' . Auth::guard('admin')->id() . '.' . $this->photo_edite->extension();
            $path = public_path('storage/front/build/images/' . $image_name);

            $img = Image::make($this->photo->getRealPath())->fit(800, 800);
            $img->save($path);
            $this->dece->update([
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
            ]);
        }
        else
        {
            $this->dece->update([
                'nom'           => $this->nom,
                'prenom'        => $this->prenom,
                'genre'         => $this->genre,
                'age'           => $this->age,
                'date_naissance'=> $this->date_naissance,
                'date_dece'     => $this->date_dece,
                'cause_deces'   => $this->cause_deces,
                'lieux_deces'   => $this->lieux_deces,
                'description'   => $this->content,
            ]);
        }




        return redirect()->route('admin.dece.index')
                         ->with('success', 'Décès ajouté avec succès');
    }

    public function render()
    {
        return view('livewire.admin.edite-dece');
    }
}
