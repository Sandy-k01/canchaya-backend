<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('cancha_id')->constrained('canchas');
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->decimal('monto', 8, 2);
            $table->string('estado', 20)->default('confirmada'); // confirmada | cancelada
            $table->timestamps();
            $table->index(['cancha_id', 'fecha']);
        });

        DB::statement("CREATE UNIQUE INDEX reservas_slot_unico
            ON reservas (cancha_id, fecha, hora_inicio) WHERE estado = 'confirmada'");
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
