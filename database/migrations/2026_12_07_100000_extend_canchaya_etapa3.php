<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Alinea la aplicación con el diseño de la etapa 2:
 *  - canchas: superficie, capacidad y estado 'mantenimiento'
 *  - horarios_cancha: horario de apertura y cierre por cancha y día (RN-05)
 *  - reservas: quién canceló, cuándo y por qué (RN-18)
 * Es aditiva: no borra datos existentes.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('canchas', function (Blueprint $table) {
            $table->string('superficie', 40)->nullable();
            $table->unsignedSmallInteger('capacidad')->nullable();
        });

        Schema::create('horarios_cancha', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cancha_id')->constrained('canchas')->cascadeOnDelete();
            $table->unsignedTinyInteger('dia_semana'); // 1 lunes ... 7 domingo (ISO)
            $table->time('hora_apertura');
            $table->time('hora_cierre');
            $table->timestamps();
            $table->unique(['cancha_id', 'dia_semana']);
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->foreignId('cancelada_por')->nullable()->constrained('users');
            $table->string('motivo_cancelacion', 255)->nullable();
            $table->timestamp('cancelada_at')->nullable();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE horarios_cancha ADD CONSTRAINT horarios_dia_valido CHECK (dia_semana BETWEEN 1 AND 7)');
            DB::statement('ALTER TABLE horarios_cancha ADD CONSTRAINT horarios_cierre_posterior CHECK (hora_cierre > hora_apertura)');
            DB::statement('ALTER TABLE reservas ADD CONSTRAINT reservas_fin_posterior CHECK (hora_fin > hora_inicio)');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE reservas DROP CONSTRAINT IF EXISTS reservas_fin_posterior');
        }

        Schema::table('reservas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancelada_por');
            $table->dropColumn(['motivo_cancelacion', 'cancelada_at']);
        });

        Schema::dropIfExists('horarios_cancha');

        Schema::table('canchas', function (Blueprint $table) {
            $table->dropColumn(['superficie', 'capacidad']);
        });
    }
};
