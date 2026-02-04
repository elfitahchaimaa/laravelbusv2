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
    Schema::create('etapes', function (Blueprint $table) {
    $table->id();
    $table->string('adresse', 50);
    $table->time('heure_passage');
    $table->foreignId('id_route')->constrained('routes');
    $table->foreignId('id_gare')->constrained('gares');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etapes');
    }
};
