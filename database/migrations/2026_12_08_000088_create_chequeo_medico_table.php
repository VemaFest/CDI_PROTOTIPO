<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('chequeo_medico', function (Blueprint $table) {
            $table->id('id_chequeo');
            $table->unsignedBigInteger('id_participante');
            $table->date('fecha_revision');
            $table->string('version_formulario', 60)->default('BL-006-03');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->decimal('peso_kg', 5, 2)->nullable();
            $table->decimal('estatura_cm', 5, 1)->nullable();
            $table->decimal('perimetro_cefalico_cm', 4, 1)->nullable();
            $table->string('estatus_desnutricion', 10)->nullable();
            $table->decimal('temperatura_c', 4, 1)->nullable();
            $table->smallInteger('pulso')->nullable();
            $table->smallInteger('respiracion')->nullable();
            $table->smallInteger('presion_sistolica')->nullable();
            $table->smallInteger('presion_diastolica')->nullable();
            $table->text('comentarios_signos')->nullable();
            $table->date('vitamina_a_ultima_dosis')->nullable();
            $table->date('desparasitacion_ultima_dosis')->nullable();
            $table->boolean('vacunas_infantiles_completas')->nullable();
            $table->text('otras_inmunizaciones')->nullable();
            $table->text('historia_medica')->nullable();
            $table->text('hallazgos_importantes')->nullable();
            $table->text('diagnostico')->nullable();
            $table->string('codigo_cie', 10)->nullable();
            $table->text('terapia_recomendacion')->nullable();
            $table->string('examinador_nombre', 150)->nullable();
            $table->string('examinador_credenciales', 150)->nullable();
            $table->date('examinador_fecha')->nullable();
            $table->unsignedBigInteger('id_usuario_firma')->nullable();
            $table->text('ruta_firma_insertada')->nullable();
            $table->dateTime('firmado_en')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_chequeo', 'id_participante'], 'chequeo_medico_id_chequeo_id_participante_unique');
            $table->index(['id_participante'], 'ix_chequeo_medico_id_participante');
            $table->index(['id_usuario_registro'], 'ix_chequeo_medico_id_usuario_registro');
            $table->index(['id_usuario_firma'], 'ix_chequeo_medico_id_usuario_firma');
            $table->foreign(['id_participante'], 'chequeo_medico_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'chequeo_medico_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
            $table->foreign(['id_usuario_firma'], 'chequeo_medico_id_usuario_firma_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chequeo_medico');
    }
};
