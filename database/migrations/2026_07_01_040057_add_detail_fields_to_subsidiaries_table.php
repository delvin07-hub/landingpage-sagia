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
            $table->string('instagram_url')->nullable()->after('website_url');
            $table->string('contact_phone')->nullable()->after('instagram_url');
            $table->string('contact_email')->nullable()->after('contact_phone');
            $table->longText('content')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('subsidiaries', function (Blueprint $table) {
            $table->dropColumn(['instagram_url', 'contact_phone', 'contact_email', 'content']);
        });
    }
};
