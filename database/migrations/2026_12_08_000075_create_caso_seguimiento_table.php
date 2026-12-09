<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('caso_seguimiento', function (Blueprint $table) {
            $table->id('id_caso_seguimiento');
            $table->unsignedBigInteger('id_participante');
            $table->date('fecha_apertura');
            $table->text('situacion');
            $table->text('apoyo_acordado');
            $table->unsignedBigInteger('id_colaborador_responsable');
            $table->date('proxima_revision')->nullable();
            $table->unsignedBigInteger('id_estado_caso_seguimiento');
            $table->date('fecha_cierre')->nullable();
            $table->text('resultado_cierre')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_caso_seguimiento_id_participante');
            $table->index(['id_colaborador_responsable'], 'ix_caso_seguimiento_id_colaborador_responsable');
            $table->index(['id_estado_caso_seguimiento'], 'ix_caso_seguimiento_id_estado_caso_seguimiento');
            $table->index(['id_usuario_registro'], 'ix_caso_seguimiento_id_usuario_registro');
            $table->foreign(['id_participante'], 'caso_seguimiento_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_estado_caso_seguimiento'], 'caso_seguimiento_id_estado_caso_seguimiento_foreign')->references(['id_estado_caso_seguimiento'])->on('estado_caso_seguimiento')->restrictOnDelete();
            $table->foreign(['id_colaborador_responsable'], 'caso_seguimiento_id_colaborador_responsable_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'caso_seguimiento_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caso_seguimiento');
    }
};
