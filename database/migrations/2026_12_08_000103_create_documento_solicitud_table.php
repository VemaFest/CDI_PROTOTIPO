<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('documento_solicitud', function (Blueprint $table) {
            $table->id('id_documento');
            $table->unsignedBigInteger('id_solicitud_reembolso');
            $table->smallInteger('version');
            $table->text('ruta_pdf');
            $table->dateTime('fecha_carga');
            $table->unsignedBigInteger('id_usuario_carga');
            $table->unsignedBigInteger('id_evento_envio')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_evento_envio'], 'documento_solicitud_id_evento_envio_unique');
            $table->unique(['id_solicitud_reembolso', 'version'], 'documento_solicitud_id_solicitud_reembolso_version_unique');
            $table->index(['id_usuario_carga'], 'ix_documento_solicitud_id_usuario_carga');
            $table->index(['id_evento_envio', 'id_solicitud_reembolso'], 'ix_documento_solicitud_id_evento_envio_id_solicitud_reembolso');
            $table->foreign(['id_solicitud_reembolso'], 'documento_solicitud_id_solicitud_reembolso_foreign')->references(['id_solicitud_reembolso'])->on('solicitud_reembolso')->restrictOnDelete();
            $table->foreign(['id_evento_envio', 'id_solicitud_reembolso'], 'documento_solicitud_id_evento_envio_id_solicitud_reembo_97912a67')->references(['id_evento', 'id_solicitud_reembolso'])->on('evento_tramite')->restrictOnDelete();
            $table->foreign(['id_usuario_carga'], 'documento_solicitud_id_usuario_carga_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documento_solicitud');
    }
};
