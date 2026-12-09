<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('entrega_reporte', function (Blueprint $table) {
            $table->id('id_entrega_reporte');
            $table->unsignedBigInteger('id_reporte_cierre');
            $table->smallInteger('version');
            $table->text('ruta_archivo');
            $table->dateTime('fecha_entrega');
            $table->unsignedBigInteger('id_usuario_entrega');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_reporte_cierre', 'version'], 'entrega_reporte_id_reporte_cierre_version_unique');
            $table->index(['id_usuario_entrega'], 'ix_entrega_reporte_id_usuario_entrega');
            $table->foreign(['id_reporte_cierre'], 'entrega_reporte_id_reporte_cierre_foreign')->references(['id_reporte_cierre'])->on('reporte_cierre')->restrictOnDelete();
            $table->foreign(['id_usuario_entrega'], 'entrega_reporte_id_usuario_entrega_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrega_reporte');
    }
};
