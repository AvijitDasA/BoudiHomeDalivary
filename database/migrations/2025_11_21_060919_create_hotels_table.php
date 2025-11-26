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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            // New fields
            $table->string('owner_name');
            $table->string('sex')->nullable(); // Male/Female/Other
            $table->date('date_of_birth')->nullable();
            $table->string('city')->nullable();
            $table->string('police_station')->nullable(); // Police Station?
            $table->string('district')->nullable(); // District
            $table->string('pin')->nullable();
            $table->string('post_office')->nullable(); // Post Office
            $table->text('address')->nullable();

            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
