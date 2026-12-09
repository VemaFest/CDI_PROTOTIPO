<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('bitacora_sesion', function (Blueprint $table) {
            $table->id('id_bitacora_sesion');
            $table->unsignedBigInteger('id_sesion');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_sesion'], 'ix_bitacora_sesion_id_sesion');
            $table->index(['id_estado_anterior'], 'ix_bitacora_sesion_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_sesion_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_sesion_id_usuario');
            $table->foreign(['id_sesion'], 'bitacora_sesion_id_sesion_foreign')->references(['id_sesion'])->on('sesion')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_sesion_id_estado_anterior_foreign')->references(['id_estado_sesion'])->on('estado_sesion')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_sesion_id_estado_nuevo_foreign')->references(['id_estado_sesion'])->on('estado_sesion')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_sesion_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_sesion');
    }
};
