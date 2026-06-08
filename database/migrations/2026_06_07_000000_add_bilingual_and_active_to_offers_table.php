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
        Schema::table('offers', function (Blueprint $table) {
            $table->string('title_ar')->nullable()->after('title');
            $table->text('description_ar')->nullable()->after('description');
            $table->boolean('is_active')->default(true)->after('validity');
            $table->integer('sort_order')->default(0)->after('is_active');
            // Expiry is now optional (permanent offers/services have no end date)
            $table->date('validity')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn(['title_ar', 'description_ar', 'is_active', 'sort_order']);
            $table->date('validity')->nullable(false)->change();
        });
    }
};
