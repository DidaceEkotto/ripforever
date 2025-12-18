<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Spatie\Permission\Models\Role;

class CreateRole extends Component
{

    public $page,$name,$title;

    public function mount($page,$title)
    {
        $this->page = $page;
        $this->title = $title;
    }

    public function saveRole()
    {
        $this->validate([
            "name"=>"required|min:3|unique:roles,name"
        ],[
            "name.required"=>"Champs obligatoire",
            "name.min"=>"3 caractères minimum",
            "name.unique"=>"Cette donnée existe déjà",
        ]);

        $role = new Role();
        $role->name = $this->name;
        $role->save();
        return redirect($this->page)->with("success","rôle créé avec succès");

    }

    public function render()
    {
        $roles = Role::all();
        return view('livewire.admin.create-role',compact('roles'));
    }
}
