<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('aviso', function (Blueprint $table) {
            $table->id('id_aviso');
            $table->unsignedBigInteger('id_participante');
            $table->string('motivo', 30);
            $table->unsignedBigInteger('id_revision')->nullable();
            $table->unsignedBigInteger('id_asignacion')->nullable();
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_emision');
            $table->unsignedBigInteger('id_estado_aviso');
            $table->dateTime('fecha_resolucion')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_aviso_id_participante');
            $table->index(['id_estado_aviso'], 'ix_aviso_id_estado_aviso');
            $table->index(['id_revision', 'id_participante'], 'ix_aviso_id_revision_id_participante');
            $table->index(['id_asignacion', 'id_participante'], 'ix_aviso_id_asignacion_id_participante');
            $table->foreign(['id_participante'], 'aviso_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_estado_aviso'], 'aviso_id_estado_aviso_foreign')->references(['id_estado_aviso'])->on('estado_aviso')->restrictOnDelete();
            $table->foreign(['id_revision', 'id_participante'], 'aviso_id_revision_id_participante_foreign')->references(['id_revision', 'id_participante'])->on('revision_familiar')->restrictOnDelete();
            $table->foreign(['id_asignacion', 'id_participante'], 'aviso_id_asignacion_id_participante_foreign')->references(['id_asignacion', 'id_participante'])->on('asignacion')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aviso');
    }
};
