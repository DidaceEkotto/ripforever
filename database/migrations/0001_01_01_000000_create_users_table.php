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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('identifiant');
            $table->string('name');
            $table->string('prenom')->nullable();
            $table->string('photo')->nullable();
            $table->string('email')->unique();
            $table->string("structure")->nullable();
            $table->string("sexe")->nullable();
            $table->string("jour")->nullable();
            $table->string("mois")->nullable();
            $table->string("annee")->nullable();
            $table->string("age")->nullable();
            $table->string("pays")->nullable();
            $table->string("region")->nullable();
            $table->string("ville")->nullable();
            $table->string("quartier")->nullable();
            $table->string("date_naissance")->nullable();
            $table->string("pays_code")->nullable();//exemple CM,CI
            $table->string("indicatif")->default("237");
            $table->string("telephone_valide")->default("non");
            $table->string("telephone")->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('update_password')->nullable();
            $table->string("est_banni")->default("non"); //verifie si l'utilisateur est banni ou non
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
    */

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
