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
    Schema::create('segments', function (Blueprint $table) {
    $table->id();
    $table->float('tarif');
    $table->time('duree_estimee');
    $table->float('distance_km');
    $table->foreignId('id_programme')->constrained('programmes');
    $table->foreignId('id_bus')->constrained('buses');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('segments');
    }
};
