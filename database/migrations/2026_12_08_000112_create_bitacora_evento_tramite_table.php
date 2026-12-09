<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('bitacora_evento_tramite', function (Blueprint $table) {
            $table->id('id_bitacora_evento_tramite');
            $table->unsignedBigInteger('id_evento');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo')->nullable();
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_evento'], 'ix_bitacora_evento_tramite_id_evento');
            $table->index(['id_estado_anterior'], 'ix_bitacora_evento_tramite_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_evento_tramite_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_evento_tramite_id_usuario');
            $table->foreign(['id_evento'], 'bitacora_evento_tramite_id_evento_foreign')->references(['id_evento'])->on('evento_tramite')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_evento_tramite_id_estado_anterior_foreign')->references(['id_estado_decision_reembolso'])->on('estado_decision_reembolso')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_evento_tramite_id_estado_nuevo_foreign')->references(['id_estado_decision_reembolso'])->on('estado_decision_reembolso')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_evento_tramite_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_evento_tramite');
    }
};
