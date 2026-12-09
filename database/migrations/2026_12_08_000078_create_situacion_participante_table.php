<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('situacion_participante', function (Blueprint $table) {
            $table->id('id_situacion');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_periodo');
            $table->unsignedBigInteger('id_estado_participante');
            $table->date('fecha_efectiva');
            $table->unsignedBigInteger('id_usuario_responsable');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('id_cuidador_solicitante')->nullable();
            $table->text('motivo')->nullable();
            $table->unsignedBigInteger('id_carta_despedida')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_carta_despedida'], 'situacion_participante_id_carta_despedida_unique');
            $table->unique(['id_participante', 'id_periodo', 'id_estado_participante'], 'situacion_participante_id_participante_id_periodo_id_es_f5445253');
            $table->index(['id_periodo'], 'ix_situacion_participante_id_periodo');
            $table->index(['id_estado_participante'], 'ix_situacion_participante_id_estado_participante');
            $table->index(['id_usuario_responsable'], 'ix_situacion_participante_id_usuario_responsable');
            $table->index(['id_cuidador_solicitante'], 'ix_situacion_participante_id_cuidador_solicitante');
            $table->index(['id_carta_despedida', 'id_participante'], 'ix_situacion_participante_id_carta_despedida_id_participante');
            $table->foreign(['id_participante'], 'situacion_participante_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_periodo'], 'situacion_participante_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
            $table->foreign(['id_estado_participante'], 'situacion_participante_id_estado_participante_foreign')->references(['id_estado_participante'])->on('estado_participante')->restrictOnDelete();
            $table->foreign(['id_cuidador_solicitante'], 'situacion_participante_id_cuidador_solicitante_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
            $table->foreign(['id_usuario_responsable'], 'situacion_participante_id_usuario_responsable_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
            $table->foreign(['id_carta_despedida', 'id_participante'], 'situacion_participante_id_carta_despedida_id_participan_56514604')->references(['id_carta', 'id_participante'])->on('carta')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('situacion_participante');
    }
};
