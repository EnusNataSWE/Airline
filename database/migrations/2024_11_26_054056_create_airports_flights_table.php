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
        Schema::create('airports_flights', function (Blueprint $table) {
            $table->id();
            $table->string('status');
            $table->timestamps();

            $table->foreignId('airports_id')->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('flights_id')->constrained()->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airports_flights');
    }
};
