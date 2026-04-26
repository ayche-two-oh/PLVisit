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
        Schema::create('emergency_routes', function (Blueprint $table) {
            $table->id();
            $table->string('building'); // Student Center, CABA, etc
            $table->string('floor');    // Ground, 2nd, 3rd, etc
            $table->string('image');    // file path
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_routes');
    }
};
