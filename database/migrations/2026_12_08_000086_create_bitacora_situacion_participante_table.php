<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('bitacora_situacion_participante', function (Blueprint $table) {
            $table->id('id_bitacora_situacion_participante');
            $table->unsignedBigInteger('id_situacion');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_situacion'], 'ix_bitacora_situacion_participante_id_situacion');
            $table->index(['id_estado_anterior'], 'ix_bitacora_situacion_participante_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_situacion_participante_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_situacion_participante_id_usuario');
            $table->foreign(['id_situacion'], 'bitacora_situacion_participante_id_situacion_foreign')->references(['id_situacion'])->on('situacion_participante')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_situacion_participante_id_estado_anterior_foreign')->references(['id_estado_participante'])->on('estado_participante')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_situacion_participante_id_estado_nuevo_foreign')->references(['id_estado_participante'])->on('estado_participante')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_situacion_participante_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_situacion_participante');
    }
};
