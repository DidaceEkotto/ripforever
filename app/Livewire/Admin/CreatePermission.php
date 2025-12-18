<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class CreatePermission extends Component
{

    public $page,$name,$title;

    public function mount($page,$title)
    {
        $this->page = $page;
        $this->title = $title;
    }

    public function savePermission()
    {
        $this->validate([
            "name"=>"required|min:3|unique:permissions,name"
        ],[
            "name.required"=>"Champs obligatoire",
            "name.min"=>"3 caractères minimum",
            "name.unique"=>"Cette donnée existe déjà",
        ]);

        $permission = new Permission();
        $permission->name = $this->name;
        $permission->save();
        return redirect($this->page)->with("success","Permission créé avec succès");

    }
    public function render()
    {
        $permissions = Permission::all();
        return view('livewire.admin.create-permission',compact('permissions'));
    }
}
