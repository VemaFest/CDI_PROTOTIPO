<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('caso_proteccion', function (Blueprint $table) {
            $table->id('id_caso');
            $table->unsignedBigInteger('id_participante');
            $table->date('fecha_caso');
            $table->text('situacion');
            $table->text('acciones')->nullable();
            $table->unsignedBigInteger('id_estado_caso_proteccion');
            $table->unsignedBigInteger('id_usuario_responsable');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_caso_proteccion_id_participante');
            $table->index(['id_estado_caso_proteccion'], 'ix_caso_proteccion_id_estado_caso_proteccion');
            $table->index(['id_usuario_responsable'], 'ix_caso_proteccion_id_usuario_responsable');
            $table->foreign(['id_participante'], 'caso_proteccion_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_estado_caso_proteccion'], 'caso_proteccion_id_estado_caso_proteccion_foreign')->references(['id_estado_caso_proteccion'])->on('estado_caso_proteccion')->restrictOnDelete();
            $table->foreign(['id_usuario_responsable'], 'caso_proteccion_id_usuario_responsable_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caso_proteccion');
    }
};
