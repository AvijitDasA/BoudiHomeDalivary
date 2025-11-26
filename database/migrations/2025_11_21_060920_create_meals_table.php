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
        Schema::create('meals', function (Blueprint $table) {
            $table->id();

            // hotel user ID
            $table->foreignId('hotel_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('name');
            $table->boolean('active')->default(1);
            $table->decimal('price_per_meal', 10, 2)->default(0);
            $table->enum('meal_time', ['breakfast','lunch','dinner'])->nullable();
            $table->enum('food_type', ['veg','non-veg','meat','fish','egg'])->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
