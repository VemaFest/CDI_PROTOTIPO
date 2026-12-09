<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('recorrido', function (Blueprint $table) {
            $table->id('id_recorrido');
            $table->unsignedBigInteger('id_ruta');
            $table->date('fecha');
            $table->string('sentido', 10);
            $table->unsignedBigInteger('id_colaborador_conductor');
            $table->unsignedBigInteger('id_colaborador_tutor');
            $table->unsignedBigInteger('id_estado_recorrido');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_ruta'], 'ix_recorrido_id_ruta');
            $table->index(['id_colaborador_conductor'], 'ix_recorrido_id_colaborador_conductor');
            $table->index(['id_colaborador_tutor'], 'ix_recorrido_id_colaborador_tutor');
            $table->index(['id_estado_recorrido'], 'ix_recorrido_id_estado_recorrido');
            $table->index(['id_usuario_registro'], 'ix_recorrido_id_usuario_registro');
            $table->foreign(['id_ruta'], 'recorrido_id_ruta_foreign')->references(['id_ruta'])->on('ruta')->restrictOnDelete();
            $table->foreign(['id_estado_recorrido'], 'recorrido_id_estado_recorrido_foreign')->references(['id_estado_recorrido'])->on('estado_recorrido')->restrictOnDelete();
            $table->foreign(['id_colaborador_conductor'], 'recorrido_id_colaborador_conductor_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_colaborador_tutor'], 'recorrido_id_colaborador_tutor_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'recorrido_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recorrido');
    }
};
