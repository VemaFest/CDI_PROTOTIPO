<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('aplicacion_vacuna', function (Blueprint $table) {
            $table->id('id_aplicacion');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_vacuna');
            $table->string('dosis', 2);
            $table->date('fecha_aplicacion');
            $table->unsignedBigInteger('id_chequeo')->nullable();
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_aplicacion_vacuna_id_participante');
            $table->index(['id_vacuna'], 'ix_aplicacion_vacuna_id_vacuna');
            $table->index(['id_usuario_registro'], 'ix_aplicacion_vacuna_id_usuario_registro');
            $table->index(['id_chequeo', 'id_participante'], 'ix_aplicacion_vacuna_id_chequeo_id_participante');
            $table->foreign(['id_participante'], 'aplicacion_vacuna_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_vacuna'], 'aplicacion_vacuna_id_vacuna_foreign')->references(['id_vacuna'])->on('vacuna')->restrictOnDelete();
            $table->foreign(['id_chequeo', 'id_participante'], 'aplicacion_vacuna_id_chequeo_id_participante_foreign')->references(['id_chequeo', 'id_participante'])->on('chequeo_medico')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'aplicacion_vacuna_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aplicacion_vacuna');
    }
};
