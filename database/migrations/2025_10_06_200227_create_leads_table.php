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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->enum('lead_type', ['buy', 'sell', 'financing']);
            $table->enum('status', ['new', 'in_progress', 'closed'])->default('new');
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('car_type_model')->nullable();
            $table->decimal('target_price', 10, 2)->unsigned()->nullable();
            $table->string('edition_trim')->nullable();
            $table->unsignedInteger('mileage')->nullable();
            $table->decimal('asking_price', 10, 2)->unsigned()->nullable();
            $table->string('photos')->nullable(); // For sell form, can store as JSON array of paths
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
