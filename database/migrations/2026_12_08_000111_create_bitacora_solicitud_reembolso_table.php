<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('bitacora_solicitud_reembolso', function (Blueprint $table) {
            $table->id('id_bitacora_solicitud_reembolso');
            $table->unsignedBigInteger('id_solicitud_reembolso');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_solicitud_reembolso'], 'ix_bitacora_solicitud_reembolso_id_solicitud_reembolso');
            $table->index(['id_estado_anterior'], 'ix_bitacora_solicitud_reembolso_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_solicitud_reembolso_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_solicitud_reembolso_id_usuario');
            $table->foreign(['id_solicitud_reembolso'], 'bitacora_solicitud_reembolso_id_solicitud_reembolso_foreign')->references(['id_solicitud_reembolso'])->on('solicitud_reembolso')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_solicitud_reembolso_id_estado_anterior_foreign')->references(['id_estado_solicitud_reembolso'])->on('estado_solicitud_reembolso')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_solicitud_reembolso_id_estado_nuevo_foreign')->references(['id_estado_solicitud_reembolso'])->on('estado_solicitud_reembolso')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_solicitud_reembolso_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_solicitud_reembolso');
    }
};
