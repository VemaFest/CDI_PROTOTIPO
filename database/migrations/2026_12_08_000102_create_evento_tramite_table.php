<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('evento_tramite', function (Blueprint $table) {
            $table->id('id_evento');
            $table->unsignedBigInteger('id_solicitud_reembolso');
            $table->string('tipo', 10);
            $table->date('fecha_evento');
            $table->unsignedBigInteger('id_estado_decision_reembolso')->nullable();
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('registrado_en');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_evento', 'id_solicitud_reembolso'], 'evento_tramite_id_evento_id_solicitud_reembolso_unique');
            $table->index(['id_solicitud_reembolso'], 'ix_evento_tramite_id_solicitud_reembolso');
            $table->index(['id_estado_decision_reembolso'], 'ix_evento_tramite_id_estado_decision_reembolso');
            $table->index(['id_usuario_registro'], 'ix_evento_tramite_id_usuario_registro');
            $table->foreign(['id_solicitud_reembolso'], 'evento_tramite_id_solicitud_reembolso_foreign')->references(['id_solicitud_reembolso'])->on('solicitud_reembolso')->restrictOnDelete();
            $table->foreign(['id_estado_decision_reembolso'], 'evento_tramite_id_estado_decision_reembolso_foreign')->references(['id_estado_decision_reembolso'])->on('estado_decision_reembolso')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'evento_tramite_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evento_tramite');
    }
};
