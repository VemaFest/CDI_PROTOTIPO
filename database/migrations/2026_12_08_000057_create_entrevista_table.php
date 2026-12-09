<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('entrevista', function (Blueprint $table) {
            $table->unsignedBigInteger('id_solicitud')->primary();
            $table->unsignedBigInteger('id_anexo')->nullable();
            $table->dateTime('fecha_entrevista')->nullable();
            $table->unsignedBigInteger('id_cuidador_informante')->nullable();
            $table->unsignedBigInteger('id_colaborador_entrevistador')->nullable();
            $table->string('version_formulario', 60)->default('Honduras 2019');
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_anexo'], 'entrevista_id_anexo_unique');
            $table->index(['id_cuidador_informante'], 'ix_entrevista_id_cuidador_informante');
            $table->index(['id_colaborador_entrevistador'], 'ix_entrevista_id_colaborador_entrevistador');
            $table->foreign(['id_solicitud'], 'entrevista_id_solicitud_foreign')->references(['id_solicitud'])->on('solicitud')->restrictOnDelete();
            $table->foreign(['id_anexo'], 'entrevista_id_anexo_foreign')->references(['id_anexo'])->on('anexo')->restrictOnDelete();
            $table->foreign(['id_cuidador_informante'], 'entrevista_id_cuidador_informante_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
            $table->foreign(['id_colaborador_entrevistador'], 'entrevista_id_colaborador_entrevistador_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrevista');
    }
};
