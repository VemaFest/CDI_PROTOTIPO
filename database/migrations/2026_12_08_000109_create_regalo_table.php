<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('regalo', function (Blueprint $table) {
            $table->id('id_regalo');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_patrocinador');
            $table->date('fecha_recepcion');
            $table->date('fecha_entrega')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('id_usuario_entrega')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_regalo_id_participante');
            $table->index(['id_patrocinador'], 'ix_regalo_id_patrocinador');
            $table->index(['id_usuario_registro'], 'ix_regalo_id_usuario_registro');
            $table->index(['id_usuario_entrega'], 'ix_regalo_id_usuario_entrega');
            $table->foreign(['id_participante'], 'regalo_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_patrocinador'], 'regalo_id_patrocinador_foreign')->references(['id_patrocinador'])->on('patrocinador')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'regalo_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
            $table->foreign(['id_usuario_entrega'], 'regalo_id_usuario_entrega_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regalo');
    }
};
