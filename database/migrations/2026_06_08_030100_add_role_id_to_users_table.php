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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('email')->constrained('roles')->nullOnDelete();
        });

        // Backfill role_id from the legacy "role" string column so nobody loses access.
        $superId = DB::table('roles')->where('name', 'super_admin')->value('id');
        $salesId = DB::table('roles')->where('name', 'sales')->value('id');

        if ($superId) {
            DB::table('users')->where('role', 'admin')->update(['role_id' => $superId]);
        }
        if ($salesId) {
            DB::table('users')->where('role', 'sales')->update(['role_id' => $salesId]);
            DB::table('users')->whereNull('role_id')->update(['role_id' => $salesId]);
        }

        // Drop the legacy string column now that role_id is the source of truth.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'sales'])->default('sales')->after('email');
        });

        // Restore legacy role string from role_id.
        $superId = DB::table('roles')->where('name', 'super_admin')->value('id');
        if ($superId) {
            DB::table('users')->where('role_id', $superId)->update(['role' => 'admin']);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });
    }
};
