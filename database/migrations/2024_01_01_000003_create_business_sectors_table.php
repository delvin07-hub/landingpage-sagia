<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_sectors', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // e.g. "Edukasi", "Teknologi", "Farming"
            $table->text('description')->nullable();      // Paragraf deskripsi singkat
            $table->string('image_path')->nullable();     // Gambar kartu bisnis
            $table->string('icon_path')->nullable();      // Opsional: ikon SVG/PNG
            $table->unsignedTinyInteger('order')->default(0); // Urutan tampil di halaman
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_sectors');
    }
};
