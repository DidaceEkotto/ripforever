<?php

namespace App\Livewire\Admin;

use Image;
use App\Models\Country;
use Livewire\Component;
use App\Models\Organisme;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class Pays extends Component
{
    use WithFileUploads;
    public $title,$page;
    public $name,$flag,$code, $organisme_id;
    public $name_edit,$flag_edit,$flag_show,$organisme_id_edit,$code_edit;
    public $id_pays;


    public function mount($title,$page)
    {
        $this->title = $title;
        $this->page = $page;
    }

    public function store()
    {
        $this->validate([
            "name"=>"required|min:2|unique:countries,name",
            "code"=>"required|unique:countries,code",
            "organisme_id"=>"required",
            "flag"=>"required|mimes:png,jpg,jpeg,webp|max:1999",
        ],[
            "name.required"=>"Nom du pays",
            "name.min"=>"Deux caractères minimum",
            "name.unique"=>"Ce pays existe déjà",
            "flag.required"=>"Drapeau obligatoire",
            "code.required"=>"code du pays",
            "code.min"=>"Deux caractères minimum",
            "code.unique"=>"Ce code existe déjà",
            "organisme_id.required"=>"Veuillez choisir un organisme",
            "flag.required"=>"Drapeau obligatoire",
            "flag.mimes"=>"le drapeau dois être au format .JPG,JPEG,WEBP ou PNG",
            "flag.max"=>"le drapeau trop lourd 1 mega maximum (1MO)",
        ]);

        $logo = $this->flag;
        $logo_name = time().'-pays-'.Auth::guard('admin')->user()->id.'.'.$logo->getClientOriginalExtension();
        $logo_resize = Image::make($logo->getRealPath());
        $logo_resize->save('storage/front/assets/imgs/'.$logo_name);

        $pays = new Country();
        $pays->admin_id = Auth::guard('admin')->user()->id;
        $pays->name = $this->name;
        $pays->code = $this->code;
        $pays->slug = Str::slug($this->name);
        $pays->flag = "storage/front/assets/imgs/{$logo_name}";
        $pays->organisme_id = $this->organisme_id;
        $pays->status = "1";
        $pays->save();
        return redirect($this->page)->with("success","Pays ajouter avec succès");

    }

    public function showUpdate($pays_id)
    {
        $pays = Country::where('id',$pays_id)->first();
        $this->id_pays = $pays->id;
        $this->name_edit = $pays->name;
        $this->flag_show = $pays->flag;
        $this->code_edit = $pays->code;
        $this->organisme_id_edit = $pays->organisme_id;
    }

    public function updatePays($pays_id)
    {

        $this->validate([
            "name_edit"=>"required|min:2|unique:countries,name,".$pays_id,
            "code_edit"=>"required|unique:countries,code,".$pays_id,
            "organisme_id_edit"=>"required",
            "flag_edit"=>"nullable|mimes:png,jpg,jpeg,webp|max:1999",
        ],[
            "name_edit.required"=>"Nom du pays",
            "name_edit.min"=>"Deux caractères minimum",
            "name_edit.unique"=>"Ce pays existe déjà",
            "code_edit.required"=>"code du pays",
            "code_edit.min"=>"Deux caractères minimum",
            "code_edit.unique"=>"Ce code existe déjà",
            "organisme_id_edit.required"=>"Veuillez choisir un organisme",
            "flag_edit.mimes"=>"le drapeau dois être au format .JPG,JPEG,WEBP ou PNG",
            "flag_edit.max"=>"le drapeau trop lourd 1 mega maximum (1MO)",
        ]);

        $pays_edite = Country::where('id',$pays_id)->first();

        if($this->flag_edit != null)
        {
            $logo = $this->flag_edit;
            $logo_name = time().'-pays-'.Auth::guard('admin')->user()->id.'.'.$logo->getClientOriginalExtension();
            $logo_resize = Image::make($logo->getRealPath());
            $logo_resize->save('storage/front/assets/imgs/'.$logo_name);


            $pays_edite->update([
                "name" => $this->name_edit,
                "code" => $this->code_edit,
                "slug" => Str::slug($this->name_edit),
                "flag" => "storage/front/assets/imgs/{$logo_name}",
                "organisme_id" => $this->organisme_id_edit,
            ]);
        }
        else
        {
            $pays_edite->update([
                "name" => $this->name_edit,
                "code" => $this->code_edit,
                "slug" => Str::slug($this->name_edit),
                "organisme_id" => $this->organisme_id_edit,
            ]);
        }


        return redirect($this->page)->with("success","Pays modifier avec succès");
    }


    public function hidePays($pays_id)
    {
        $pays = Country::where('id',$pays_id)->first();
        $pays->update([
            "status"=>"0"
        ]);

        return redirect($this->page)->with("success","Opération effectuer avec succès");
    }
    public function showPays($pays_id)
    {
        $pays = Country::where('id',$pays_id)->first();
        $pays->update([
            "status"=>"1"
        ]);

        return redirect($this->page)->with("success","Opération effectuer avec succès");
    }
    public function render()
    {
        $countries = Country::all();
        $organismes = Organisme::where('status','1')->get();
        return view('livewire.admin.pays',compact('countries','organismes'));
    }
}
