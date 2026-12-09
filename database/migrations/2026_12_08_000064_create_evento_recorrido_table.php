<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('evento_recorrido', function (Blueprint $table) {
            $table->uuid('id_evento')->primary();
            $table->unsignedBigInteger('id_recorrido');
            $table->string('tipo', 10);
            $table->unsignedBigInteger('id_parada')->nullable();
            $table->unsignedBigInteger('id_colaborador_tutor');
            $table->dateTime('capturado_en');
            $table->dateTime('recibido_en');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_recorrido', 'id_parada'], 'evento_recorrido_id_recorrido_id_parada_unique');
            $table->index(['id_parada'], 'ix_evento_recorrido_id_parada');
            $table->index(['id_colaborador_tutor'], 'ix_evento_recorrido_id_colaborador_tutor');
            $table->foreign(['id_recorrido'], 'evento_recorrido_id_recorrido_foreign')->references(['id_recorrido'])->on('recorrido')->restrictOnDelete();
            $table->foreign(['id_parada'], 'evento_recorrido_id_parada_foreign')->references(['id_parada'])->on('parada_ruta')->restrictOnDelete();
            $table->foreign(['id_colaborador_tutor'], 'evento_recorrido_id_colaborador_tutor_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evento_recorrido');
    }
};
