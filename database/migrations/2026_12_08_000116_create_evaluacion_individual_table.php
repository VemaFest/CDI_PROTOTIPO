<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('evaluacion_individual', function (Blueprint $table) {
            $table->id('id_evaluacion');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_meta');
            $table->date('fecha_evaluacion');
            $table->unsignedBigInteger('id_colaborador_tutor');
            $table->string('nombre_instrumento', 150);
            $table->decimal('puntaje', 6, 2);
            $table->boolean('logro_objetivo')->nullable();
            $table->text('ruta_evaluacion');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_participante', 'id_meta'], 'evaluacion_individual_id_participante_id_meta_unique');
            $table->index(['id_meta'], 'ix_evaluacion_individual_id_meta');
            $table->index(['id_colaborador_tutor'], 'ix_evaluacion_individual_id_colaborador_tutor');
            $table->index(['id_usuario_registro'], 'ix_evaluacion_individual_id_usuario_registro');
            $table->foreign(['id_participante'], 'evaluacion_individual_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_meta'], 'evaluacion_individual_id_meta_foreign')->references(['id_meta'])->on('meta_indicador')->restrictOnDelete();
            $table->foreign(['id_colaborador_tutor'], 'evaluacion_individual_id_colaborador_tutor_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'evaluacion_individual_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluacion_individual');
    }
};
