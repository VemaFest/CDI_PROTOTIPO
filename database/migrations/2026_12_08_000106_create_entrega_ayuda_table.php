<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('entrega_ayuda', function (Blueprint $table) {
            $table->id('id_entrega');
            $table->unsignedBigInteger('id_distribucion');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_estado_entrega_ayuda');
            $table->smallInteger('cantidad_prevista')->nullable();
            $table->smallInteger('cantidad_entregada')->nullable();
            $table->date('fecha_entrega')->nullable();
            $table->boolean('firma_verificada')->default(false);
            $table->dateTime('fecha_verificacion')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('id_usuario_verificacion')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_distribucion', 'id_participante'], 'entrega_ayuda_id_distribucion_id_participante_unique');
            $table->index(['id_participante'], 'ix_entrega_ayuda_id_participante');
            $table->index(['id_estado_entrega_ayuda'], 'ix_entrega_ayuda_id_estado_entrega_ayuda');
            $table->index(['id_usuario_registro'], 'ix_entrega_ayuda_id_usuario_registro');
            $table->index(['id_usuario_verificacion'], 'ix_entrega_ayuda_id_usuario_verificacion');
            $table->foreign(['id_distribucion'], 'entrega_ayuda_id_distribucion_foreign')->references(['id_distribucion'])->on('distribucion_ayuda')->restrictOnDelete();
            $table->foreign(['id_participante'], 'entrega_ayuda_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_estado_entrega_ayuda'], 'entrega_ayuda_id_estado_entrega_ayuda_foreign')->references(['id_estado_entrega_ayuda'])->on('estado_entrega_ayuda')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'entrega_ayuda_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
            $table->foreign(['id_usuario_verificacion'], 'entrega_ayuda_id_usuario_verificacion_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrega_ayuda');
    }
};
