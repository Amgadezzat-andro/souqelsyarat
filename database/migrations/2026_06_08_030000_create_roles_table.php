<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->text('description')->nullable();
            $table->json('permissions')->nullable(); // array of permission keys, e.g. ["cars.view","cars.manage"]
            $table->boolean('is_super_admin')->default(false);
            $table->timestamps();
        });

        // Seed the baseline roles.
        DB::table('roles')->insert([
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin',
                'description' => 'Full, unrestricted access to the entire CMS.',
                'permissions' => null, // super admin bypasses permission checks
                'is_super_admin' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'sales',
                'display_name' => 'Sales',
                'description' => 'Handles leads and can view the car catalogue.',
                'permissions' => json_encode(['leads.view', 'leads.manage', 'cars.view', 'contact_messages.view']),
                'is_super_admin' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
