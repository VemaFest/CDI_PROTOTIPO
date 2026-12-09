<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('respuesta_compassion', function (Blueprint $table) {
            $table->id('id_respuesta_compassion');
            $table->unsignedBigInteger('id_envio');
            $table->unsignedBigInteger('id_estado_respuesta_compassion');
            $table->dateTime('fecha_respuesta')->nullable();
            $table->decimal('porcentaje_ppi', 5, 2)->nullable();
            $table->unsignedBigInteger('id_colaborador_registra_respuesta')->nullable();
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_envio'], 'respuesta_compassion_id_envio_unique');
            $table->index(['id_estado_respuesta_compassion'], 'ix_respuesta_compassion_id_estado_respuesta_compassion');
            $table->index(['id_colaborador_registra_respuesta'], 'ix_respuesta_compassion_id_colaborador_registra_respuesta');
            $table->foreign(['id_envio'], 'respuesta_compassion_id_envio_foreign')->references(['id_envio'])->on('envio_ppi')->restrictOnDelete();
            $table->foreign(['id_estado_respuesta_compassion'], 'respuesta_compassion_id_estado_respuesta_compassion_foreign')->references(['id_estado_respuesta_compassion'])->on('estado_respuesta_compassion')->restrictOnDelete();
            $table->foreign(['id_colaborador_registra_respuesta'], 'respuesta_compassion_id_colaborador_registra_respuesta_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuesta_compassion');
    }
};
