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
        Schema::table('subsidiaries', function (Blueprint $table) {
            $table->dropForeign(['business_sector_id']);
            $table->dropColumn('business_sector_id');
        });

        Schema::dropIfExists('business_sectors');
    }

    public function down(): void
    {
        Schema::create('business_sectors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('icon_path')->nullable();
            $table->unsignedTinyInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('subsidiaries', function (Blueprint $table) {
            $table->foreignId('business_sector_id')
                ->nullable()
                ->constrained('business_sectors')
                ->nullOnDelete();
        });
    }
};
