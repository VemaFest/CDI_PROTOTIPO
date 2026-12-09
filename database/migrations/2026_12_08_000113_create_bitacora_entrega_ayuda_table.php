<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('bitacora_entrega_ayuda', function (Blueprint $table) {
            $table->id('id_bitacora_entrega_ayuda');
            $table->unsignedBigInteger('id_entrega');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_entrega'], 'ix_bitacora_entrega_ayuda_id_entrega');
            $table->index(['id_estado_anterior'], 'ix_bitacora_entrega_ayuda_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_entrega_ayuda_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_entrega_ayuda_id_usuario');
            $table->foreign(['id_entrega'], 'bitacora_entrega_ayuda_id_entrega_foreign')->references(['id_entrega'])->on('entrega_ayuda')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_entrega_ayuda_id_estado_anterior_foreign')->references(['id_estado_entrega_ayuda'])->on('estado_entrega_ayuda')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_entrega_ayuda_id_estado_nuevo_foreign')->references(['id_estado_entrega_ayuda'])->on('estado_entrega_ayuda')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_entrega_ayuda_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_entrega_ayuda');
    }
};
