<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('patrocinio', function (Blueprint $table) {
            $table->id('id_patrocinio');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_patrocinador')->nullable();
            $table->unsignedBigInteger('id_estado_patrocinio');
            $table->date('fecha_asignacion')->nullable();
            $table->date('vigente_hasta')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_patrocinio_id_participante');
            $table->index(['id_patrocinador'], 'ix_patrocinio_id_patrocinador');
            $table->index(['id_estado_patrocinio'], 'ix_patrocinio_id_estado_patrocinio');
            $table->index(['id_usuario_registro'], 'ix_patrocinio_id_usuario_registro');
            $table->foreign(['id_participante'], 'patrocinio_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_patrocinador'], 'patrocinio_id_patrocinador_foreign')->references(['id_patrocinador'])->on('patrocinador')->restrictOnDelete();
            $table->foreign(['id_estado_patrocinio'], 'patrocinio_id_estado_patrocinio_foreign')->references(['id_estado_patrocinio'])->on('estado_patrocinio')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'patrocinio_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patrocinio');
    }
};
