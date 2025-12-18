<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('identifiant');
            $table->string('role_user');
            $table->string('name');
            $table->string('prenom')->nullable();
            $table->string('photo')->nullable();
            $table->string('user_name')->nullable();
            $table->string('email')->unique();
            $table->string("sexe")->nullable();
            $table->string("jour")->nullable();
            $table->string("mois")->nullable();
            $table->string("annee")->nullable();
            $table->string("age")->nullable();
            $table->string("pays")->nullable();
            $table->string("region")->nullable();
            $table->string("ville")->nullable();
            $table->string("pays_code")->nullable();//exemple CM,CI
            $table->string("indicatif")->default("+237");
            $table->string("telephone_valide")->default("non");
            $table->string("telephone")->nullable();
            $table->string("poste")->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('default_password');
            $table->string('password');
            $table->string("est_banni")->default("non"); //verifie si l'utilisateur est banni ou non
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
