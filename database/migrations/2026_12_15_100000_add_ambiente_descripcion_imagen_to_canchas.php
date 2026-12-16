<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Datos para mostrar cada cancha: si es al aire libre o cubierta (de salón),
 * una descripción corta y la imagen. Es aditiva: no borra datos existentes.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('canchas', function (Blueprint $table) {
            $table->string('ambiente', 20)->default('aire_libre'); // aire_libre | cubierta
            $table->text('descripcion')->nullable();
            $table->string('imagen', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('canchas', function (Blueprint $table) {
            $table->dropColumn(['ambiente', 'descripcion', 'imagen']);
        });
    }
};
