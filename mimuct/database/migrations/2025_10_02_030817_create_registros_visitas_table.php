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
        Schema::create('registros_visitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('total_visitantes');
            $table->integer('menores_edad');
            $table->integer('adultos');
            $table->integer('hombres')->unsigned()->default(0);
            $table->integer('mujeres')->unsigned()->default(0);
            $table->string('foto_url')->nullable();
            $table->datetime('hora_inicio')->useCurrent();
            $table->datetime('hora_fin')->nullable();
            $table->enum('status', ['activo', 'finalizado'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros_visitas');
    }
};