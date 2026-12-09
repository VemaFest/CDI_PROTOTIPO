<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('sesion', function (Blueprint $table) {
            $table->id('id_sesion');
            $table->unsignedBigInteger('id_periodo');
            $table->unsignedBigInteger('id_contenido')->nullable();
            $table->date('fecha_sesion')->nullable();
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();
            $table->unsignedBigInteger('id_colaborador_responsable')->nullable();
            $table->unsignedBigInteger('id_estado_sesion');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('id_colaborador_programa');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_periodo'], 'ix_sesion_id_periodo');
            $table->index(['id_contenido'], 'ix_sesion_id_contenido');
            $table->index(['id_colaborador_responsable'], 'ix_sesion_id_colaborador_responsable');
            $table->index(['id_estado_sesion'], 'ix_sesion_id_estado_sesion');
            $table->index(['id_colaborador_programa'], 'ix_sesion_id_colaborador_programa');
            $table->foreign(['id_periodo'], 'sesion_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
            $table->foreign(['id_contenido'], 'sesion_id_contenido_foreign')->references(['id_contenido'])->on('contenido_curricular')->restrictOnDelete();
            $table->foreign(['id_estado_sesion'], 'sesion_id_estado_sesion_foreign')->references(['id_estado_sesion'])->on('estado_sesion')->restrictOnDelete();
            $table->foreign(['id_colaborador_responsable'], 'sesion_id_colaborador_responsable_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_colaborador_programa'], 'sesion_id_colaborador_programa_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesion');
    }
};
