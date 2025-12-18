<?php

namespace App\Livewire\Admin;

use App\Models\Aide;
use Image;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class CreateAides extends Component
{

    use WithFileUploads;

    public $trixId;

    public $titre = '';
    public $image = '';
    public $content = '';
    public $type = '';

    public function mount()
    {
        $this->trixId = 'trix-' . Str::random(8);
    }


    public function save()
    {
        $this->validate([
            'titre'          => 'required|min:2',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3000',
            'content'      => 'required|min:50',
            'type'      => 'required',
        ],[
            'titre.required' => 'Le titre est obligatoire',
            'titre.min' => 'Le titre doit contenir au moins 2 caractères',
            'image.required' => 'L\'image est obligatoire',
            'image.mimes' => 'L\'image doit être au format jpg, jpeg, png, webp ou gif',
            'image.max' => 'L\'image doit peser moins de 3 Mo',
            'content.required' => 'Le contenu est obligatoire',
            'content.min' => 'Le contenu doit contenir au moins 50 caractères',
            'type.required' => 'Le type est obligatoire',
        ]);

        // Upload photo
        $imageUpload = $this->image;
        $image_name = time() . '-aide-' . Auth::guard('admin')->user()->id . '.' . $imageUpload->getClientOriginalExtension();
        $image_resize = Image::make($imageUpload->getRealPath())->resize(175, 175);
        $image_resize->save('storage/front/build/images/' . $image_name);

        Aide::create([
            'admin_id'      => Auth::guard('admin')->id(),
            'titre'           => $this->titre,
            "slug"          => Str::slug($this->titre),
            'image'        => 'storage/front/build/images/' . $image_name,
            'content'         => $this->content,
            'type'          => $this->type,
            'status'        => 1,
        ]);

        return redirect()->route('admin.aides.index')
                         ->with('success', 'Aides ajouté avec succès');
    }

    public function render()
    {
        return view('livewire.admin.create-aides');
    }
}
