<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('reporte_cierre', function (Blueprint $table) {
            $table->id('id_reporte_cierre');
            $table->unsignedBigInteger('id_cierre');
            $table->unsignedBigInteger('id_tipo_reporte');
            $table->unsignedBigInteger('id_estado_cierre')->default(1);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_cierre', 'id_tipo_reporte'], 'reporte_cierre_id_cierre_id_tipo_reporte_unique');
            $table->unique(['id_cierre', 'id_reporte_cierre'], 'reporte_cierre_id_cierre_id_reporte_cierre_unique');
            $table->index(['id_tipo_reporte'], 'ix_reporte_cierre_id_tipo_reporte');
            $table->index(['id_estado_cierre'], 'ix_reporte_cierre_id_estado_cierre');
            $table->foreign(['id_cierre'], 'reporte_cierre_id_cierre_foreign')->references(['id_cierre'])->on('cierre_periodo')->restrictOnDelete();
            $table->foreign(['id_tipo_reporte'], 'reporte_cierre_id_tipo_reporte_foreign')->references(['id_tipo_reporte'])->on('tipo_reporte')->restrictOnDelete();
            $table->foreign(['id_estado_cierre'], 'reporte_cierre_id_estado_cierre_foreign')->references(['id_estado_cierre'])->on('estado_cierre')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reporte_cierre');
    }
};
