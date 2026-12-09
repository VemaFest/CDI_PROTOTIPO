<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('bitacora_convocatoria', function (Blueprint $table) {
            $table->id('id_bitacora_convocatoria');
            $table->unsignedBigInteger('id_convocatoria');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_convocatoria'], 'ix_bitacora_convocatoria_id_convocatoria');
            $table->index(['id_estado_anterior'], 'ix_bitacora_convocatoria_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_convocatoria_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_convocatoria_id_usuario');
            $table->foreign(['id_convocatoria'], 'bitacora_convocatoria_id_convocatoria_foreign')->references(['id_convocatoria'])->on('convocatoria')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_convocatoria_id_estado_anterior_foreign')->references(['id_estado_convocatoria'])->on('estado_convocatoria')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_convocatoria_id_estado_nuevo_foreign')->references(['id_estado_convocatoria'])->on('estado_convocatoria')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_convocatoria_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_convocatoria');
    }
};
