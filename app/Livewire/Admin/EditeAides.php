<?php

namespace App\Livewire\Admin;

use Image;
use App\Models\Aide;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class EditeAides extends Component
{
    public $aide;

    use WithFileUploads;

    public $trixId;

    public $titre = '';
    public $image = '';
    public $content = '';
    public $image_edite = '';
    public $type = '';

    public function mount($aide)
    {
        $this->aide = $aide;
        $this->titre = $this->aide->titre;
        $this->image = $this->aide->image;
        $this->content = $this->aide->content;
        $this->type = $this->aide->type;
        $this->trixId = 'trix-' . Str::random(8);
    }

    public function editeAide()
    {
        $this->validate([
            'titre'          => 'required|min:2',
            'image_edite'       => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3000',
            'content'      => 'required|min:50',
            'type'      => 'required',
        ],[
            'titre.required' => 'Le titre est obligatoire',
            'titre.min' => 'Le titre doit contenir au moins 2 caractères',
            'image_edite.required' => 'L\'image est obligatoire',
            'image_edite.mimes' => 'L\'image doit être au format jpg, jpeg, png, webp ou gif',
            'image_edite.max' => 'L\'image doit peser moins de 3 Mo',
            'content.required' => 'Le contenu est obligatoire',
            'content.min' => 'Le contenu doit contenir au moins 50 caractères',
            'type.required' => 'Le type est obligatoire',
        ]);

        // Upload photo
        $imageUpload = $this->image_edite;

        if ($imageUpload) {
            $image_name = time() . '-aide-' . Auth::guard('admin')->user()->id . '.' . $imageUpload->getClientOriginalExtension();
            $image_resize = Image::make($imageUpload->getRealPath())->resize(175, 175);
            $image_resize->save('storage/front/build/images/' . $image_name);
        }

        $this->aide->update([
            'titre'           => $this->titre,
            "slug"          => Str::slug($this->titre),
            'image'        => $imageUpload ? 'storage/front/build/images/' . $image_name : $this->aide->image,
            'content'         => $this->content,
            'type'          => $this->type,
        ]);

        return redirect()->route('admin.aides.index')
                         ->with('success', 'Aide ajouté avec succès');
    }

    public function deleteAide($id)
    {
        $aide = Aide::find($id);
        $aide->delete();
        return redirect()->route('admin.aides.index')
                         ->with('success', 'Aide supprimé avec succès');
    }
    public function render()
    {
        return view('livewire.admin.edite-aides');
    }
}
