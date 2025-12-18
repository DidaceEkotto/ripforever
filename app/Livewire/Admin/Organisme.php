<?php

namespace App\Livewire\Admin;

use Image;
use Livewire\Component;
use App\Models\Organisme as OrganisationModel;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class Organisme extends Component
{

    use WithFileUploads;
    public $title,$page;
    public $name,$flag;
    public $name_edit,$flag_edit,$flag_show;
    public $id_organisme;

    public function mount($title,$page)
    {
        $this->title = $title;
        $this->page = $page;
    }

    public function store()
    {
        $this->validate([
            "name"=>"required|unique:organismes,name",
            "flag"=>"required|mimes:png,jpg,jpeg,webp|max:1999",
        ],[
            "flag.required"=>"Drapeau obligatoire",
            "flag.mimes"=>"le drapeau dois être au format .JPG,JPEG,WEBP ou PNG",
            "flag.max"=>"le drapeau trop lourd 1 mega maximum (1MO)",
        ]);

        $logo = $this->flag;
        $logo_name = time().'-flag-'.Auth::guard('admin')->user()->id.'.'.$logo->getClientOriginalExtension();
        $logo_resize = Image::make($logo->getRealPath());
        $logo_resize->save('storage/front/assets/imgs/'.$logo_name);

        $organisme = new OrganisationModel();
        $organisme->admin_id = Auth::guard('admin')->user()->id;
        $organisme->name = $this->name;
        $organisme->slug = Str::slug($this->name);
        $organisme->flag = "storage/front/assets/imgs/{$logo_name}";
        $organisme->status = "1";
        $organisme->save();
        return redirect($this->page)->with("success","Organisme ajouter avec succès");

    }

    public function showUpdate($organisme_id)
    {
        $organisme = OrganisationModel::where('id',$organisme_id)->first();
        $this->id_organisme = $organisme->id;
        $this->name_edit = $organisme->name;
        $this->flag_show = $organisme->flag;
    }

    public function updateOrganisme($organisme_id)
    {

        $this->validate([
            "name_edit"=>"required|unique:organismes,name,".$organisme_id,
            "flag_edit"=>"nullable|mimes:png,jpg,jpeg,webp|max:1999",
        ],[
            "flag_edit.mimes"=>"le drapeau dois être au format .JPG,JPEG,WEBP ou PNG",
            "flag_edit.max"=>"le drapeau trop lourd 1 mega maximum (1MO)",
        ]);

        $organisme_edite = OrganisationModel::where('id',$organisme_id)->first();

        if($this->flag_edit != null)
        {
            $logo = $this->flag_edit;
            $logo_name = time().'-flag_edit-'.Auth::guard('admin')->user()->id.'.'.$logo->getClientOriginalExtension();
            $logo_resize = Image::make($logo->getRealPath());
            $logo_resize->save('storage/front/assets/imgs/'.$logo_name);


            $organisme_edite->update([
                "name" => $this->name_edit,
                "slug" => Str::slug($this->name_edit),
                "flag"=>"storage/front/assets/imgs/{$logo_name}",
            ]);
        }
        else
        {
            $organisme_edite->update([
                "name" => $this->name_edit,
                "slug" => Str::slug($this->name_edit),
            ]);
        }


        return redirect($this->page)->with("success","Organisme modifier avec succès");
    }


    public function hideOrganisme($organisation_id)
    {
        $badge = OrganisationModel::where('id',$organisation_id)->first();
        $badge->update([
            "status"=>"0"
        ]);

        return redirect($this->page)->with("success","Opération effectuer avec succès");
    }
    public function showOrganisme($organisation_id)
    {
        $badge = OrganisationModel::where('id',$organisation_id)->first();
        $badge->update([
            "status"=>"1"
        ]);

        return redirect($this->page)->with("success","Opération effectuer avec succès");
    }
    public function render()
    {
        $organismes = OrganisationModel::all();
        return view('livewire.admin.organisme', compact('organismes'));
    }
}
