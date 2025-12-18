<?php

namespace App\Livewire\Admin;

use Image;
use App\Models\Admin;
use App\Models\Country;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class CreateAdmin extends Component
{
    use WithFileUploads;

    public $nom, $identifiant, $prenom, $user_name, $email, $photo, $indicatif, $telephone, $password, $pays, $poste;
    public $page, $title, $admins, $genre;
    public $roles = [], $permissions = [], $status;

    public function mount($page, $title, $admins)
    {
        $this->page = $page;
        $this->title = $title;
        $this->admins = $admins;
    }

    public function saveAdmin()
    {
        $this->validate([
            "nom" => "required|min:2",
            "prenom" => "nullable|min:2",
            "user_name" => "required|min:2|unique:admins,user_name",
            "email" => "required|email|unique:admins,email",
            "photo" => "required|mimes:jpg,jpeg,webp,png|max:2999",
            //"indicatif" => "required",
            "telephone" => "required|numeric|min:9",
            "pays" => "required",
            "poste" => "required",
            "genre" => "required",
            'roles' => 'required|array', // Les rôles sélectionnés
            'permissions' => 'required|array', // Les permissions sélectionnées
            'status' => 'required',
        ], [
            "nom.required" => "Votre nom",
            "nom.min" => "Nom trop cours 2 caractères minimums",
            "prenom.min" => "Prenom trop cours 2 caractères minimums",
            "user_name.required" => "Nom d'utilisateur",
            "user_name.min" => "Nom d'utilisateur trop cours 2 caractères minimums"
        ]);
        $photo = $this->photo;
        $photo_name = time() . '-photo-' . Auth::guard('admin')->user()->id . '.' . $photo->getClientOriginalExtension();
        $photo_resize = Image::make($photo->getRealPath())->resize(175, 175);
        $photo_resize->save('storage/front/assets/imgs/' . $photo_name);


        $admin = new Admin();
        $admin->identifiant = "jf-" . rand(99, 999);
        $admin->name = $this->nom;
        $admin->prenom = $this->prenom;
        $admin->user_name = $this->user_name;
        $admin->email = $this->email;
        $admin->photo = "storage/front/assets/imgs/{$photo_name}";
        $admin->telephone = $this->telephone;
        $admin->pays = $this->pays;
        $admin->poste = $this->poste;
        $admin->password = Hash::make("000000");
        $admin->sexe = $this->genre;
        $admin->role_user = "0";
        $admin->save();

        if (!empty($this->roles)) {
            $admin->syncRoles($this->roles);
        }
        if (!empty($this->permissions)) {
            $admin->syncPermissions($this->permissions);
        }

        return redirect()->route('admin.profile.admin_liste')->with("success", "Admin ajouter avec succès");
    }

    public function render()
    {
        $countries = Country::where('status', '1')->get();
        $roleAdmins = Role::all();
        $permissionAdmins = Permission::all();
        return view('livewire.admin.create-admin',compact('countries','roleAdmins','permissionAdmins'));
    }
}
