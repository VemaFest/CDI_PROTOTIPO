<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('bitacora_asistencia', function (Blueprint $table) {
            $table->id('id_bitacora_asistencia');
            $table->unsignedBigInteger('id_asistencia');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_asistencia'], 'ix_bitacora_asistencia_id_asistencia');
            $table->index(['id_estado_anterior'], 'ix_bitacora_asistencia_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_asistencia_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_asistencia_id_usuario');
            $table->foreign(['id_asistencia'], 'bitacora_asistencia_id_asistencia_foreign')->references(['id_asistencia'])->on('asistencia')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_asistencia_id_estado_anterior_foreign')->references(['id_estado_asistencia'])->on('estado_asistencia')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_asistencia_id_estado_nuevo_foreign')->references(['id_estado_asistencia'])->on('estado_asistencia')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_asistencia_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_asistencia');
    }
};
