<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('tipo_reporte', function (Blueprint $table) {
            $table->id('id_tipo_reporte');
            $table->unsignedBigInteger('id_area');
            $table->smallInteger('proceso_origen');
            $table->string('nombre', 150);
            $table->boolean('requerido')->default(true);
            $table->boolean('activo')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['proceso_origen', 'nombre'], 'tipo_reporte_proceso_origen_nombre_unique');
            $table->index(['id_area'], 'ix_tipo_reporte_id_area');
            $table->foreign(['id_area'], 'tipo_reporte_id_area_foreign')->references(['id_area'])->on('area_cierre')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipo_reporte');
    }
};
