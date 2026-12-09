<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('solicitud_reembolso', function (Blueprint $table) {
            $table->id('id_solicitud_reembolso');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_cuidador_solicitante');
            $table->date('fecha_recepcion');
            $table->unsignedBigInteger('id_estado_solicitud_reembolso');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_solicitud_reembolso_id_participante');
            $table->index(['id_cuidador_solicitante'], 'ix_solicitud_reembolso_id_cuidador_solicitante');
            $table->index(['id_estado_solicitud_reembolso'], 'ix_solicitud_reembolso_id_estado_solicitud_reembolso');
            $table->index(['id_usuario_registro'], 'ix_solicitud_reembolso_id_usuario_registro');
            $table->foreign(['id_participante'], 'solicitud_reembolso_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_cuidador_solicitante'], 'solicitud_reembolso_id_cuidador_solicitante_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
            $table->foreign(['id_estado_solicitud_reembolso'], 'solicitud_reembolso_id_estado_solicitud_reembolso_foreign')->references(['id_estado_solicitud_reembolso'])->on('estado_solicitud_reembolso')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'solicitud_reembolso_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitud_reembolso');
    }
};
