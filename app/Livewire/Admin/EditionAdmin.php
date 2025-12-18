<?php

namespace App\Livewire\Admin;

use App\Models\Country;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class EditionAdmin extends Component
{
    use WithFileUploads;

    public $nom, $identifiant, $prenom, $user_name, $email, $photo_edite, $indicatif, $telephone, $password, $pays, $poste;
    public $page, $title, $admin, $genre;
    public $roles = [], $permissions = [], $status;
    public $image_show;

    public function mount($page, $title, $admin)
    {
        $this->page = $page;
        $this->title = $title;
        $this->admin = $admin;
        $this->nom = $this->admin->name;
        $this->prenom = $this->admin->prenom;
        $this->telephone = $this->admin->telephone;
        $this->user_name = $this->admin->user_name;
        $this->genre = $this->admin->sexe;
        $this->email = $this->admin->email;
        $this->pays = $this->admin->pays;
        $this->poste = $this->admin->poste;
        $this->status = $this->admin->status;
        $this->image_show = $this->admin->photo;
        $this->roles = $admin->roles->pluck('name')->toArray();
        $this->permissions = $admin->permissions->pluck('name')->toArray();
    }

    public function editeAdmin()
    {
        $this->validate([
            "nom" => "required|min:2",
            "prenom" => "nullable|min:2",
            "user_name" => "required|min:2|unique:admins,user_name,".$this->admin->id,
            "email" => "required|email|unique:admins,email,".$this->admin->id,
            "photo_edite" => "nullable|mimes:jpg,jpeg,webp,png|max:2999",
            //"indicatif" => "required",
            "telephone" => "required|numeric|min:9",
            "pays" => "required",
            "poste" => "required",
            "genre" => "required",
            'roles' => 'required|array', // Les rôles sélectionnés
            'permissions' => 'required|array', // Les permissions sélectionnées
            // 'status' => 'required',
        ], [
            "nom.required" => "Votre nom",
            "nom.min" => "Nom trop cours 2 caractères minimums",
            "prenom.min" => "Prenom trop cours 2 caractères minimums",
            "user_name.required" => "Nom d'utilisateur",
            "user_name.min" => "Nom d'utilisateur trop cours 2 caractères minimums"
        ]);



        if($this->photo_edite != null)
        {
            $photo = $this->photo_edite;
            $photo_name = time() . '-photo-' . auth()->id() . '.' . $photo->getClientOriginalExtension();
            $photo_resize = Image::make($photo->getRealPath())->resize(175, 175);
            $photo_resize->save('storage/front/assets/imgs/' . $photo_name);
            $this->admin->update([
                "name" => $this->nom,
                "prenom" => $this->prenom,
                "user_name" => $this->user_name,
                "email" => $this->email,
                "photo" => "storage/front/images/{$photo_name}",
                "telephone" => $this->telephone,
                "pays" => $this->pays,
                "poste" => $this->poste,
                "sexe" => $this->genre,
            ]);
        }
        else
        {
            $this->admin->update([
                "name" => $this->nom,
                "prenom" => $this->prenom,
                "user_name" => $this->user_name,
                "email" => $this->email,
                "telephone" => $this->telephone,
                "pays" => $this->pays,
                "poste" => $this->poste,
                "sexe" => $this->genre,
            ]);
        }


        $this->admin->syncRoles($this->roles);
        $this->admin->syncPermissions($this->permissions);

        return redirect()->route('admin.profile.admin_liste')->with("success", "Admin modifier avec succès");
    }

    public function render()
    {
        $countries = Country::where('status', '1')->get();
        $roleAdmins = Role::all();
        $permissionAdmins = Permission::all();
        return view('livewire.admin.edition-admin',compact('countries','roleAdmins','permissionAdmins'));
    }
}
