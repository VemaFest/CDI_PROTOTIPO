<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('solicitud', function (Blueprint $table) {
            $table->id('id_solicitud');
            $table->unsignedBigInteger('id_convocatoria');
            $table->string('correlativo', 30);
            $table->unsignedBigInteger('id_candidato');
            $table->dateTime('vinculo_desde');
            $table->dateTime('fecha_recepcion');
            $table->unsignedBigInteger('id_comunidad_recepcion');
            $table->text('domicilio_recepcion');
            $table->smallInteger('minutos_traslado')->nullable();
            $table->smallInteger('valoracion_espiritual')->nullable();
            $table->unsignedBigInteger('id_colaborador_receptor');
            $table->unsignedBigInteger('id_estado_cupo_solicitud');
            $table->dateTime('fecha_decision_cupo')->nullable();
            $table->unsignedBigInteger('id_colaborador_registra_cupo')->nullable();
            $table->text('motivo_cupo')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_convocatoria', 'id_candidato'], 'solicitud_id_convocatoria_id_candidato_unique');
            $table->unique(['id_convocatoria', 'correlativo'], 'solicitud_id_convocatoria_correlativo_unique');
            $table->unique(['id_solicitud', 'id_candidato'], 'solicitud_id_solicitud_id_candidato_unique');
            $table->index(['id_comunidad_recepcion'], 'ix_solicitud_id_comunidad_recepcion');
            $table->index(['id_colaborador_receptor'], 'ix_solicitud_id_colaborador_receptor');
            $table->index(['id_estado_cupo_solicitud'], 'ix_solicitud_id_estado_cupo_solicitud');
            $table->index(['id_colaborador_registra_cupo'], 'ix_solicitud_id_colaborador_registra_cupo');
            $table->index(['id_candidato', 'vinculo_desde'], 'ix_solicitud_id_candidato_vinculo_desde');
            $table->foreign(['id_convocatoria'], 'solicitud_id_convocatoria_foreign')->references(['id_convocatoria'])->on('convocatoria')->restrictOnDelete();
            $table->foreign(['id_comunidad_recepcion'], 'solicitud_id_comunidad_recepcion_foreign')->references(['id_comunidad'])->on('comunidad')->restrictOnDelete();
            $table->foreign(['id_estado_cupo_solicitud'], 'solicitud_id_estado_cupo_solicitud_foreign')->references(['id_estado_cupo_solicitud'])->on('estado_cupo_solicitud')->restrictOnDelete();
            $table->foreign(['id_candidato', 'vinculo_desde'], 'solicitud_id_candidato_vinculo_desde_foreign')->references(['id_candidato', 'vigente_desde'])->on('vinculo_familiar')->restrictOnDelete();
            $table->foreign(['id_colaborador_receptor'], 'solicitud_id_colaborador_receptor_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_colaborador_registra_cupo'], 'solicitud_id_colaborador_registra_cupo_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud');
    }
};
