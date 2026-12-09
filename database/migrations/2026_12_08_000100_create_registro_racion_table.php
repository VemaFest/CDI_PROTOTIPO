<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('registro_racion', function (Blueprint $table) {
            $table->id('id_registro');
            $table->unsignedBigInteger('id_sesion');
            $table->date('fecha_servicio');
            $table->smallInteger('cantidad_prevista')->nullable();
            $table->smallInteger('cantidad_servida')->nullable();
            $table->unsignedBigInteger('id_colaborador_responsable');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_sesion'], 'registro_racion_id_sesion_unique');
            $table->index(['id_colaborador_responsable'], 'ix_registro_racion_id_colaborador_responsable');
            $table->index(['id_usuario_registro'], 'ix_registro_racion_id_usuario_registro');
            $table->foreign(['id_sesion'], 'registro_racion_id_sesion_foreign')->references(['id_sesion'])->on('sesion')->restrictOnDelete();
            $table->foreign(['id_colaborador_responsable'], 'registro_racion_id_colaborador_responsable_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'registro_racion_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_racion');
    }
};
