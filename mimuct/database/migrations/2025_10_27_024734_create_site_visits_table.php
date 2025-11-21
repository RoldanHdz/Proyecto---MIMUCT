<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->string('page_identifier', 50)->unique()->default('home')->comment('Identificador de la página, ej. home');
            $table->bigInteger('visit_count')->unsigned()->default(0)->comment('Contador de visitas');
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate()->useCurrent();
        });

        // Insertar el registro inicial para la página principal
        DB::table('site_visits')->insert([
            'page_identifier' => 'home',
            'visit_count' => 0
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};