<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('participacion_actividad', function (Blueprint $table) {
            $table->id('id_participacion');
            $table->unsignedBigInteger('id_actividad');
            $table->unsignedBigInteger('id_participante')->nullable();
            $table->boolean('firma_verificada')->default(false);
            $table->dateTime('fecha_verificacion')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_actividad', 'id_participante'], 'participacion_actividad_id_actividad_id_participante_unique');
            $table->index(['id_participante'], 'ix_participacion_actividad_id_participante');
            $table->index(['id_usuario_registro'], 'ix_participacion_actividad_id_usuario_registro');
            $table->foreign(['id_actividad'], 'participacion_actividad_id_actividad_foreign')->references(['id_actividad'])->on('actividad_comunitaria')->restrictOnDelete();
            $table->foreign(['id_participante'], 'participacion_actividad_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'participacion_actividad_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participacion_actividad');
    }
};
