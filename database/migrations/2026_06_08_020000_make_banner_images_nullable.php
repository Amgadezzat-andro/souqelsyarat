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
        Schema::table('banners', function (Blueprint $table) {
            // Allow video-only slider banners (no images required)
            $table->string('desktop_image')->nullable()->change();
            $table->string('mobile_image')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('desktop_image')->nullable(false)->change();
            $table->string('mobile_image')->nullable(false)->change();
        });
    }
};
