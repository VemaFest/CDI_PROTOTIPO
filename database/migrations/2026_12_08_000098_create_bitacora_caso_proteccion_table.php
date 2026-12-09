<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('bitacora_caso_proteccion', function (Blueprint $table) {
            $table->id('id_bitacora_caso_proteccion');
            $table->unsignedBigInteger('id_caso');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_caso'], 'ix_bitacora_caso_proteccion_id_caso');
            $table->index(['id_estado_anterior'], 'ix_bitacora_caso_proteccion_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_caso_proteccion_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_caso_proteccion_id_usuario');
            $table->foreign(['id_caso'], 'bitacora_caso_proteccion_id_caso_foreign')->references(['id_caso'])->on('caso_proteccion')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_caso_proteccion_id_estado_anterior_foreign')->references(['id_estado_caso_proteccion'])->on('estado_caso_proteccion')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_caso_proteccion_id_estado_nuevo_foreign')->references(['id_estado_caso_proteccion'])->on('estado_caso_proteccion')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_caso_proteccion_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_caso_proteccion');
    }
};
