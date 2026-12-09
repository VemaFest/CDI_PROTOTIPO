<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('responsable_actividad', function (Blueprint $table) {
            $table->id('id_responsable_actividad');
            $table->unsignedBigInteger('id_actividad');
            $table->unsignedBigInteger('id_colaborador_responsable');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_actividad', 'id_colaborador_responsable'], 'responsable_actividad_id_actividad_id_colaborador_respo_db39f98c');
            $table->index(['id_colaborador_responsable'], 'ix_responsable_actividad_id_colaborador_responsable');
            $table->foreign(['id_actividad'], 'responsable_actividad_id_actividad_foreign')->references(['id_actividad'])->on('actividad_comunitaria')->restrictOnDelete();
            $table->foreign(['id_colaborador_responsable'], 'responsable_actividad_id_colaborador_responsable_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responsable_actividad');
    }
};
