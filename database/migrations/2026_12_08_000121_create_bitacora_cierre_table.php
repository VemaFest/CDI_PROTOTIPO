<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('bitacora_cierre', function (Blueprint $table) {
            $table->id('id_bitacora_cierre');
            $table->unsignedBigInteger('id_cierre');
            $table->unsignedBigInteger('id_reporte_cierre');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();
            $table->softDeletes();

            $table->index(['id_cierre', 'id_reporte_cierre'], 'ix_bitacora_cierre_id_cierre_reporte');
            $table->index(['id_estado_anterior'], 'ix_bitacora_cierre_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_cierre_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_cierre_id_usuario');
            $table->foreign(['id_estado_anterior'], 'bitacora_cierre_id_estado_anterior_foreign')->references(['id_estado_cierre'])->on('estado_cierre')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_cierre_id_estado_nuevo_foreign')->references(['id_estado_cierre'])->on('estado_cierre')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_cierre_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
            $table->foreign(['id_cierre', 'id_reporte_cierre'], 'bitacora_cierre_id_cierre_id_reporte_cierre_foreign')->references(['id_cierre', 'id_reporte_cierre'])->on('reporte_cierre')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_cierre');
    }
};
