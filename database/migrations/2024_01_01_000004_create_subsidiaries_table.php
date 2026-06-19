<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subsidiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_sector_id')       // Relasi ke bidang bisnis
                  ->nullable()
                  ->constrained('business_sectors')
                  ->nullOnDelete();
            $table->string('name');                       // e.g. "Core Media", "San's Farm"
            $table->string('brand_name')->nullable();     // Brand pendek jika ada
            $table->text('description')->nullable();
            $table->string('logo_path')->nullable();      // Logo anak perusahaan
            $table->string('website_url')->nullable();    // e.g. "alurin.id"
            $table->unsignedTinyInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subsidiaries');
    }
};
