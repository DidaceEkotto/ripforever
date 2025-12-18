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
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string("nom");
            $table->string("slug");
            $table->string("type_entreprise")->nullable();
            $table->string("activite")->nullable();
            $table->string("logo")->nullable();
            $table->string("numero_cni_password")->nullable();
            $table->string("numero_registre_commerce")->nullable();
            $table->string("adresse")->nullable();
            $table->string("indicatif")->default("+237");
            $table->string("telephone")->nullable();
            $table->string("email")->nullable();
            $table->string("site_web")->nullable();
            $table->string("facebook")->nullable();
            $table->string("twitter")->nullable();
            $table->string("instagram")->nullable();
            $table->string("linkedin")->nullable();
            $table->string("status")->default("0");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entreprises');
    }
};
