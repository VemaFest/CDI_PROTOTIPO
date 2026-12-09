<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('asistencia', function (Blueprint $table) {
            $table->id('id_asistencia');
            $table->unsignedBigInteger('id_sesion');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_seccion_registro');
            $table->unsignedBigInteger('id_estado_asistencia');
            $table->string('modalidad', 15);
            $table->unsignedBigInteger('id_colaborador_tutor');
            $table->dateTime('fecha_captura');
            $table->dateTime('fecha_correccion')->nullable();
            $table->unsignedBigInteger('id_colaborador_corrige')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_sesion', 'id_participante'], 'asistencia_id_sesion_id_participante_unique');
            $table->index(['id_participante'], 'ix_asistencia_id_participante');
            $table->index(['id_estado_asistencia'], 'ix_asistencia_id_estado_asistencia');
            $table->index(['id_colaborador_tutor'], 'ix_asistencia_id_colaborador_tutor');
            $table->index(['id_colaborador_corrige'], 'ix_asistencia_id_colaborador_corrige');
            $table->index(['id_sesion', 'id_seccion_registro'], 'ix_asistencia_id_sesion_id_seccion_registro');
            $table->foreign(['id_participante'], 'asistencia_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_estado_asistencia'], 'asistencia_id_estado_asistencia_foreign')->references(['id_estado_asistencia'])->on('estado_asistencia')->restrictOnDelete();
            $table->foreign(['id_sesion', 'id_seccion_registro'], 'asistencia_id_sesion_id_seccion_registro_foreign')->references(['id_sesion', 'id_seccion'])->on('sesion_seccion')->restrictOnDelete();
            $table->foreign(['id_colaborador_tutor'], 'asistencia_id_colaborador_tutor_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_colaborador_corrige'], 'asistencia_id_colaborador_corrige_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencia');
    }
};
