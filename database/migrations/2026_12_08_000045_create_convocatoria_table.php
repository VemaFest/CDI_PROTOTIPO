<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('convocatoria', function (Blueprint $table) {
            $table->id('id_convocatoria');
            $table->unsignedBigInteger('id_periodo');
            $table->date('fecha_apertura');
            $table->date('fecha_cierre');
            $table->smallInteger('cupo_ingreso')->default(25);
            $table->unsignedBigInteger('id_estado_convocatoria');
            $table->unsignedBigInteger('id_colaborador_apertura');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_periodo'], 'convocatoria_id_periodo_unique');
            $table->index(['id_estado_convocatoria'], 'ix_convocatoria_id_estado_convocatoria');
            $table->index(['id_colaborador_apertura'], 'ix_convocatoria_id_colaborador_apertura');
            $table->foreign(['id_periodo'], 'convocatoria_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
            $table->foreign(['id_estado_convocatoria'], 'convocatoria_id_estado_convocatoria_foreign')->references(['id_estado_convocatoria'])->on('estado_convocatoria')->restrictOnDelete();
            $table->foreign(['id_colaborador_apertura'], 'convocatoria_id_colaborador_apertura_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('convocatoria');
    }
};
