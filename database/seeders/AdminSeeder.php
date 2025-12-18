<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = new Admin();
        $admin->identifiant = "awu-".rand(99,999);
        $admin->name = "Jeannot";
        $admin->prenom = "gates";
        $admin->user_name = "jeannot_gates";
        $admin->email = "jeannotgates@gmail.com";
        $admin->indicatif = "+237";
        $admin->telephone = "699435843";
        $admin->password = \Illuminate\Support\Facades\Hash::make("000000");
        $admin->default_password = "1";
        $admin->poste = "Fondateur";
        $admin->est_banni = "non";
        $admin->role_user = "1";
        $admin->save();

        // Assigner le rôle et la permission après la création de l'admin
        $admin->assignRole('admin');  // Le rôle admin a le garde 'admin'
        $admin->givePermissionTo('tous');  // Permission 'tous' pour le garde 'admin'
    }
}
