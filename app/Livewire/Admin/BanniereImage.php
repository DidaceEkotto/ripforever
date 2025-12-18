<?php

namespace App\Livewire\Admin;

use Image;
use Livewire\Component;
use App\Models\Banniere;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class BanniereImage extends Component
{

    use WithFileUploads;
    public $page,$title, $bannieres;
    public $text_bouton,$image,$date_debut,$date_fin,$petit_text,$grand_text,$lien;
    public $text_bouton_edite,$image_show,$image_edite,$date_debut_edite,$date_fin_edite,$petit_text_edite,$grand_text_edite,$lien_edite;
    public $bannierId;

    public function mount($page,$title, $bannieres)
    {
        $this->page = $page;
        $this->title = $title;
        $this->bannieres = $bannieres;
    }

    public function save()
    {
        $this->validate([
            "image"=>"required|image|mimes:png,jpg,jpeg,webp,gif,svg|max:2999",
            "date_debut"=>"nullable|date",
            "date_fin"=>"nullable|date",
            "text_bouton"=>"nullable|min:5",
            "petit_text"=>"nullable|min:5",
            "grand_text"=>"nullable|min:5",
            "lien"=>"nullable|url"
        ]);

        $image = $this->image;
        $image_name = time() . '-banniere-' . Auth::guard('admin')->user()->id . '.' . $image->getClientOriginalExtension();
        $image_resize = Image::make($image->getRealPath());
        $image_resize->save('storage/front/build/images/' . $image_name);

        Banniere::create([
            "admin_id"=> Auth::guard('admin')->user()->id,
            "image"=>"storage/front/build/images/{$image_name}",
            "date_debut"=> date("d/m/Y", strtotime($this->date_debut)),
            "date_fin"=> date("d/m/Y", strtotime($this->date_fin)),
            "petit_text"=> $this->petit_text,
            "grand_text"=>$this->grand_text,
            "text_bouton"=>$this->text_bouton,
            "lien"=>$this->lien,
            "status"=>"1"
        ]);
        return redirect($this->page)->with("success", "Banniere ajouter avec succès");
    }

    public function showModalInformation($idBanniere)
    {
        $ban = Banniere::where('id',$idBanniere)->first();
        $this->bannierId = $ban->id;
        $this->image_show = $ban->image;
        $this->date_debut_edite = date('d-m-Y', strtotime($ban->date_debut));
        $this->date_fin_edite = $ban->date_fin;
        $this->petit_text_edite = $ban->petit_text;
        $this->grand_text_edite = $ban->grand_text;
        $this->lien_edite = $ban->lien;
        $this->text_bouton_edite = $ban->text_bouton;
    }

    public function edite($idBanniere)
    {
        $ban = Banniere::where('id',$idBanniere)->first();

        $this->validate([
            "image_edite"=>"nullable|image|mimes:png,jpg,jpeg,webp,gif,svg|max:2999",
            "date_debut_edite"=>"nullable|date",
            "date_fin_edite"=>"nullable|date",
            "petit_text_edite"=>"nullable|min:5",
            "grand_text_edite"=>"nullable|min:5",
            "text_bouton"=>"nullable|min:5",
            "lien_edite"=>"nullable|url"
        ]);

        if($this->image_edite != null)
        {
            $image = $this->image_edite;
            $image_name = time() . '-banniere-' . Auth::guard('admin')->user()->id . '.' . $image->getClientOriginalExtension();
            $image_resize = Image::make($image->getRealPath());
            $image_resize->save('storage/front/build/images' . $image_name);

            $ban->update([
                "image"=>"storage/front/build/images/{$image_name}",
                "date_debut"=> date("d/m/Y", strtotime($this->date_debut_edite)),
                "date_fin"=> date("d/m/Y", strtotime($this->date_fin_edite)),
                "petit_text"=> $this->petit_text_edite,
                "grand_text"=>$this->grand_text_edite,
                "lien"=>$this->lien_edite,
                "text_bouton"=>$this->text_bouton_edite
            ]);
        }
        else
        {
            $ban->update([
                "date_debut"=> date("d/m/Y", strtotime($this->date_debut_edite)),
                "date_fin"=> date("d/m/Y", strtotime($this->date_fin_edite)),
                "petit_text"=> $this->petit_text_edite,
                "grand_text"=>$this->grand_text_edite,
                "lien"=>$this->lien_edite,
                "text_bouton"=>$this->text_bouton_edite
            ]);
        }

        return redirect($this->page)->with("success", "Banniere Modifier avec succès");
    }

    public function deleteBanniere($idBanniere)
    {
        $ban = Banniere::where('id',$idBanniere)->first();
        $ban->delete();
        return redirect($this->page)->with("success", "Banniere Supprimer Avec succès");
    }


    public function render()
    {
        return view('livewire.admin.banniere-image');
    }
}
