<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('asignacion', function (Blueprint $table) {
            $table->id('id_asignacion');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_seccion')->nullable();
            $table->unsignedBigInteger('id_estado_asignacion');
            $table->dateTime('fecha_registro');
            $table->dateTime('vigente_desde')->nullable();
            $table->dateTime('vigente_hasta')->nullable();
            $table->text('motivo_pendiente')->nullable();
            $table->unsignedBigInteger('id_colaborador_asigna');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_asignacion', 'id_participante'], 'asignacion_id_asignacion_id_participante_unique');
            $table->index(['id_participante'], 'ix_asignacion_id_participante');
            $table->index(['id_seccion'], 'ix_asignacion_id_seccion');
            $table->index(['id_estado_asignacion'], 'ix_asignacion_id_estado_asignacion');
            $table->index(['id_colaborador_asigna'], 'ix_asignacion_id_colaborador_asigna');
            $table->foreign(['id_participante'], 'asignacion_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_seccion'], 'asignacion_id_seccion_foreign')->references(['id_seccion'])->on('seccion')->restrictOnDelete();
            $table->foreign(['id_estado_asignacion'], 'asignacion_id_estado_asignacion_foreign')->references(['id_estado_asignacion'])->on('estado_asignacion')->restrictOnDelete();
            $table->foreign(['id_colaborador_asigna'], 'asignacion_id_colaborador_asigna_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignacion');
    }
};
