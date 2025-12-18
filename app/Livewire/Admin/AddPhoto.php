<?php

namespace App\Livewire\Admin;

use App\Models\Photo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Image;
use Livewire\WithFileUploads;
class AddPhoto extends Component
{
    use WithFileUploads;

    public $page, $photo,$dece;

    public function mount($page, $dece)
    {
        $this->page = $page;
        $this->dece = $dece;
    }

    public function storeImage()
    {
        $this->validate([
            "photo"=>"required|mimes:png,jpg,jpeg,webp|max:2999"
        ]);

        $image_name = time() . '-' . Auth::guard('admin')->id() . '.' . $this->photo->extension();
        $path = public_path('storage/front/build/images/' . $image_name);

        $img = Image::make($this->photo->getRealPath());
        $img->save($path);

        $photo = new Photo();
        $photo->admin_id = Auth::guard("admin")->user()->id;
        $photo->dece_id = $this->dece->id;
        $photo->photo = "storage/front/build/images/{$image_name}";
        $photo->type = "dece";
        $photo->save();
        return redirect($this->page)->with("success", "Photo ajouter avec succès");
    }

    public function deletePhoto($photoId)
    {
        $photo = Photo::where('id', $photoId)->first();
        $photo->delete();
        return redirect($this->page)->with("success", "Photo supprimer avec succès");
    }

    public function render()
    {
        $allPhotos = Photo::where('dece_id',$this->dece->id)->get();
        return view('livewire.admin.add-photo',compact('allPhotos'));
    }
}
