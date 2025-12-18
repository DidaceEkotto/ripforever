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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string("admin_id");
            $table->string("logo");
            $table->string("seo_image")->nullable();
            $table->string("company_name");
            $table->string("slug");
            $table->string("bp")->nullable();
            $table->string("email");
            $table->string("secondary_email")->nullable();
            $table->string("country_code")->default("+237");
            $table->string("phone");
            $table->string("secondary_phone")->nullable();
            $table->string("location")->nullable();
            $table->string("country")->default("cameroon");
            $table->string("region")->nullable();
            $table->string("city")->nullable();
            $table->string("keywords")->nullable();
            $table->string("sms_active")->default("non");
            $table->string("facebook")->nullable();
            $table->string("twitter")->nullable();
            $table->string("tiktok")->nullable();
            $table->string("instagram")->nullable();
            $table->string("youtube")->nullable();
            $table->string("linkedin")->nullable();
            $table->string("whatsapp")->nullable();
            // $table->string("maintenance")->default("non");
            $table->string("start_date_maintenance")->nullable();
            $table->string("end_date_maintenance")->nullable();
            $table->string('is_online')->default("non");
            $table->string('is_maintenance')->default("non");
            $table->string("google_play_link")->nullable();
            $table->string("app_store_link")->nullable();
            $table->text("description")->nullable();
            $table->string("status");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
