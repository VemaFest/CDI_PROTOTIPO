<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('actividad_comunitaria', function (Blueprint $table) {
            $table->id('id_actividad');
            $table->unsignedBigInteger('id_convocatoria');
            $table->unsignedBigInteger('id_evidencia')->nullable();
            $table->string('nombre_asistente', 200)->nullable();
            $table->unsignedBigInteger('id_colaborador_tutor')->nullable();
            $table->unsignedBigInteger('id_tipo_actividad');
            $table->string('nombre', 200);
            $table->date('fecha_actividad');
            $table->string('lugar', 200);
            $table->string('organizador', 150)->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_evidencia'], 'actividad_comunitaria_id_evidencia_unique');
            $table->index(['id_tipo_actividad'], 'ix_actividad_comunitaria_id_tipo_actividad');
            $table->index(['id_usuario_registro'], 'ix_actividad_comunitaria_id_usuario_registro');
            $table->index(['id_convocatoria'], 'ix_actividad_comunitaria_id_convocatoria');
            $table->index(['id_colaborador_tutor'], 'ix_actividad_comunitaria_id_colaborador_tutor');
            $table->foreign(['id_convocatoria'], 'actividad_comunitaria_id_convocatoria_foreign')->references(['id_convocatoria'])->on('convocatoria')->restrictOnDelete();
            $table->foreign(['id_evidencia'], 'actividad_comunitaria_id_evidencia_foreign')->references(['id_evidencia'])->on('evidencia_actividad')->restrictOnDelete();
            $table->foreign(['id_colaborador_tutor'], 'actividad_comunitaria_id_colaborador_tutor_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_tipo_actividad'], 'actividad_comunitaria_id_tipo_actividad_foreign')->references(['id_tipo_actividad'])->on('tipo_actividad')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'actividad_comunitaria_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_comunitaria');
    }
};
