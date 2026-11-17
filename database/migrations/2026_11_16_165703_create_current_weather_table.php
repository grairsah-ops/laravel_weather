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
        Schema::create('current_weather', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->decimal('temperature', 6, 2)->nullable();
            $table->string('temperature_unit')->nullable();
            $table->decimal('humidity', 6, 2)->nullable();
            $table->decimal('wind_speed', 6, 2)->nullable();
            $table->decimal('wind_gust', 6, 2)->nullable();
            $table->decimal('precipitation', 6, 2)->nullable();
            $table->string('precipitation_unit')->nullable();
            $table->timestamps();
            $table->unique('city_id');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('current_weather');
    }
};
