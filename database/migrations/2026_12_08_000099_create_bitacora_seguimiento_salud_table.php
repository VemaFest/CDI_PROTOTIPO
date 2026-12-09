<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('bitacora_seguimiento_salud', function (Blueprint $table) {
            $table->id('id_bitacora_seguimiento_salud');
            $table->unsignedBigInteger('id_seguimiento');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_seguimiento'], 'ix_bitacora_seguimiento_salud_id_seguimiento');
            $table->index(['id_estado_anterior'], 'ix_bitacora_seguimiento_salud_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_seguimiento_salud_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_seguimiento_salud_id_usuario');
            $table->foreign(['id_seguimiento'], 'bitacora_seguimiento_salud_id_seguimiento_foreign')->references(['id_seguimiento'])->on('seguimiento_salud')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_seguimiento_salud_id_estado_anterior_foreign')->references(['id_estado_seguimiento_salud'])->on('estado_seguimiento_salud')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_seguimiento_salud_id_estado_nuevo_foreign')->references(['id_estado_seguimiento_salud'])->on('estado_seguimiento_salud')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_seguimiento_salud_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_seguimiento_salud');
    }
};
