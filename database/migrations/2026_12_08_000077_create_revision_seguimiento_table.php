<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('revision_seguimiento', function (Blueprint $table) {
            $table->id('id_revision_seguimiento');
            $table->unsignedBigInteger('id_caso_seguimiento');
            $table->unsignedBigInteger('id_evidencia')->nullable();
            $table->date('fecha_revision');
            $table->text('observaciones');
            $table->text('acuerdos')->nullable();
            $table->text('resultado')->nullable();
            $table->date('proxima_revision')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_evidencia'], 'revision_seguimiento_id_evidencia_unique');
            $table->unique(['id_revision_seguimiento', 'id_caso_seguimiento'], 'revision_seguimiento_id_revision_seguimiento_id_caso_se_b45753f1');
            $table->index(['id_caso_seguimiento'], 'ix_revision_seguimiento_id_caso_seguimiento');
            $table->index(['id_usuario_registro'], 'ix_revision_seguimiento_id_usuario_registro');
            $table->foreign(['id_caso_seguimiento'], 'revision_seguimiento_id_caso_seguimiento_foreign')->references(['id_caso_seguimiento'])->on('caso_seguimiento')->restrictOnDelete();
            $table->foreign(['id_evidencia'], 'revision_seguimiento_id_evidencia_foreign')->references(['id_evidencia_seguimiento'])->on('evidencia_seguimiento')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'revision_seguimiento_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_seguimiento');
    }
};
