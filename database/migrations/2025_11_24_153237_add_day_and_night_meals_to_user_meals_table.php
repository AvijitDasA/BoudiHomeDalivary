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
        Schema::table('user_meals', function (Blueprint $table) {
            //
            $table->string('day_meal_id')->nullable()->after('id');
            $table->string('night_meal_id')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_meals', function (Blueprint $table) {
            //
             $table->dropColumn(['day_meal_id', 'night_meal_id']);
        });
    }
};
