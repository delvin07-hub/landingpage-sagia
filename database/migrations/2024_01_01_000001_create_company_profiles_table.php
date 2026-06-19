<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');                        // PT. Sandi Grup Indonesia
            $table->string('brand_name')->nullable();      // SAGIA
            $table->string('tagline')->nullable();         // "Bertumbuh bersama membangun masa depan bersama"
            $table->text('description')->nullable();       // "Siapa Kami" section
            $table->string('logo_path')->nullable();       // Path file logo
            $table->string('hero_image_path')->nullable(); // Background hero section
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('maps_url')->nullable();        // Link Google Maps
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('about_image_path')->nullable(); // Gambar section "About Me"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
