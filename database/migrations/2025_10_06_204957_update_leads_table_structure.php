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
        Schema::table('leads', function (Blueprint $table) {
            // Drop old status enum
            $table->dropColumn('status');
        });

        Schema::table('leads', function (Blueprint $table) {
            // Add new status enum with correct values
            $table->enum('status', ['new', 'contacted', 'converted', 'lost'])->default('new')->after('lead_type');

            // Add new columns for different lead types
            $table->string('type')->nullable()->after('status'); // Will be same as lead_type
            $table->string('brand')->nullable()->after('car_type_model');
            $table->string('model')->nullable()->after('brand');
            $table->integer('year')->nullable()->after('model');
            $table->string('condition')->nullable()->after('mileage');
            $table->decimal('budget', 10, 2)->unsigned()->nullable()->after('condition');
            $table->decimal('amount', 10, 2)->unsigned()->nullable()->after('budget');
            $table->text('message')->nullable()->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'type',
                'brand',
                'model',
                'year',
                'condition',
                'budget',
                'amount',
                'message',
            ]);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->enum('status', ['new', 'in_progress', 'closed'])->default('new')->after('lead_type');
        });
    }
};
