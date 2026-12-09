<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('bitacora_caso_seguimiento', function (Blueprint $table) {
            $table->id('id_bitacora_caso_seguimiento');
            $table->unsignedBigInteger('id_caso_seguimiento');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_caso_seguimiento'], 'ix_bitacora_caso_seguimiento_id_caso_seguimiento');
            $table->index(['id_estado_anterior'], 'ix_bitacora_caso_seguimiento_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_caso_seguimiento_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_caso_seguimiento_id_usuario');
            $table->foreign(['id_caso_seguimiento'], 'bitacora_caso_seguimiento_id_caso_seguimiento_foreign')->references(['id_caso_seguimiento'])->on('caso_seguimiento')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_caso_seguimiento_id_estado_anterior_foreign')->references(['id_estado_caso_seguimiento'])->on('estado_caso_seguimiento')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_caso_seguimiento_id_estado_nuevo_foreign')->references(['id_estado_caso_seguimiento'])->on('estado_caso_seguimiento')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_caso_seguimiento_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_caso_seguimiento');
    }
};
