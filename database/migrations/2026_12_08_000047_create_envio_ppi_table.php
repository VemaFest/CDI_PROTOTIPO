<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('envio_ppi', function (Blueprint $table) {
            $table->id('id_envio');
            $table->unsignedBigInteger('id_solicitud');
            $table->unsignedBigInteger('id_estado_envio_ppi');
            $table->dateTime('fecha_envio')->nullable();
            $table->string('destinatario', 200);
            $table->text('ruta_ppi_enviado')->nullable();
            $table->text('ruta_foto_participante_enviada')->nullable();
            $table->text('ruta_foto_vivienda_enviada')->nullable();
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('id_colaborador_remitente');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_solicitud'], 'ix_envio_ppi_id_solicitud');
            $table->index(['id_estado_envio_ppi'], 'ix_envio_ppi_id_estado_envio_ppi');
            $table->index(['id_colaborador_remitente'], 'ix_envio_ppi_id_colaborador_remitente');
            $table->foreign(['id_solicitud'], 'envio_ppi_id_solicitud_foreign')->references(['id_solicitud'])->on('solicitud')->restrictOnDelete();
            $table->foreign(['id_estado_envio_ppi'], 'envio_ppi_id_estado_envio_ppi_foreign')->references(['id_estado_envio_ppi'])->on('estado_envio_ppi')->restrictOnDelete();
            $table->foreign(['id_colaborador_remitente'], 'envio_ppi_id_colaborador_remitente_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('envio_ppi');
    }
};
