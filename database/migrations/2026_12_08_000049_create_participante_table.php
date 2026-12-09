<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('participante', function (Blueprint $table) {
            $table->unsignedBigInteger('id_participante')->primary();
            $table->unsignedBigInteger('id_envio_ppi');
            $table->string('codigo_participante', 30);
            $table->string('correlativo_matricula', 30);
            $table->dateTime('fecha_matricula');
            $table->unsignedBigInteger('id_estado_participante');
            $table->unsignedBigInteger('id_colaborador_matricula');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_envio_ppi'], 'participante_id_envio_ppi_unique');
            $table->unique(['codigo_participante'], 'participante_codigo_participante_unique');
            $table->unique(['correlativo_matricula'], 'participante_correlativo_matricula_unique');
            $table->index(['id_estado_participante'], 'ix_participante_id_estado_participante');
            $table->index(['id_colaborador_matricula'], 'ix_participante_id_colaborador_matricula');
            $table->foreign(['id_participante'], 'participante_id_participante_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
            $table->foreign(['id_envio_ppi'], 'participante_id_envio_ppi_foreign')->references(['id_envio'])->on('envio_ppi')->restrictOnDelete();
            $table->foreign(['id_estado_participante'], 'participante_id_estado_participante_foreign')->references(['id_estado_participante'])->on('estado_participante')->restrictOnDelete();
            $table->foreign(['id_colaborador_matricula'], 'participante_id_colaborador_matricula_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participante');
    }
};
