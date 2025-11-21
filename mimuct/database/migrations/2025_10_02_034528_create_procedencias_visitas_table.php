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
        Schema::create('procedencias_visitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registro_visita_id')->constrained('registros_visitas')->onDelete('cascade');
            $table->string('nombre_lugar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procedencias_visitas');
    }
};