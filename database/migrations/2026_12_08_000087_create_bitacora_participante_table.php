<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('bitacora_participante', function (Blueprint $table) {
            $table->id('id_bitacora_participante');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_participante', 'fecha_cambio'], 'ix_bitacora_participante_fecha');
            $table->index(['id_estado_anterior'], 'ix_bitacora_participante_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_participante_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_participante_id_usuario');
            $table->foreign(['id_participante'], 'bitacora_participante_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_participante_id_estado_anterior_foreign')->references(['id_estado_participante'])->on('estado_participante')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_participante_id_estado_nuevo_foreign')->references(['id_estado_participante'])->on('estado_participante')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_participante_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_participante');
    }
};
