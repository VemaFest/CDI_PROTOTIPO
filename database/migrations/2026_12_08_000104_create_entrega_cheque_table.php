<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('entrega_cheque', function (Blueprint $table) {
            $table->unsignedBigInteger('id_solicitud_reembolso')->primary();
            $table->date('fecha_entrega');
            $table->unsignedBigInteger('id_cuidador_receptor');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('registrado_en');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_cuidador_receptor'], 'ix_entrega_cheque_id_cuidador_receptor');
            $table->index(['id_usuario_registro'], 'ix_entrega_cheque_id_usuario_registro');
            $table->foreign(['id_solicitud_reembolso'], 'entrega_cheque_id_solicitud_reembolso_foreign')->references(['id_solicitud_reembolso'])->on('solicitud_reembolso')->restrictOnDelete();
            $table->foreign(['id_cuidador_receptor'], 'entrega_cheque_id_cuidador_receptor_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'entrega_cheque_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrega_cheque');
    }
};
