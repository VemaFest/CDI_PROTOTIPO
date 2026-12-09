<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('bitacora_respuesta_compassion', function (Blueprint $table) {
            $table->id('id_bitacora_respuesta_compassion');
            $table->unsignedBigInteger('id_respuesta_compassion');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_respuesta_compassion'], 'ix_bitacora_respuesta_compassion_id_respuesta_compassion');
            $table->index(['id_estado_anterior'], 'ix_bitacora_respuesta_compassion_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_respuesta_compassion_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_respuesta_compassion_id_usuario');
            $table->foreign(['id_respuesta_compassion'], 'bitacora_respuesta_compassion_id_respuesta_compassion_foreign')->references(['id_respuesta_compassion'])->on('respuesta_compassion')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_respuesta_compassion_id_estado_anterior_foreign')->references(['id_estado_respuesta_compassion'])->on('estado_respuesta_compassion')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_respuesta_compassion_id_estado_nuevo_foreign')->references(['id_estado_respuesta_compassion'])->on('estado_respuesta_compassion')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_respuesta_compassion_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_respuesta_compassion');
    }
};
