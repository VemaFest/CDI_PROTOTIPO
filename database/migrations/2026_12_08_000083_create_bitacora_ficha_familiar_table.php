<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('bitacora_ficha_familiar', function (Blueprint $table) {
            $table->id('id_bitacora_ficha_familiar');
            $table->unsignedBigInteger('id_ficha');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_ficha'], 'ix_bitacora_ficha_familiar_id_ficha');
            $table->index(['id_estado_anterior'], 'ix_bitacora_ficha_familiar_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_ficha_familiar_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_ficha_familiar_id_usuario');
            $table->foreign(['id_ficha'], 'bitacora_ficha_familiar_id_ficha_foreign')->references(['id_ficha'])->on('ficha_familiar')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_ficha_familiar_id_estado_anterior_foreign')->references(['id_estado_ficha_familiar'])->on('estado_ficha_familiar')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_ficha_familiar_id_estado_nuevo_foreign')->references(['id_estado_ficha_familiar'])->on('estado_ficha_familiar')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_ficha_familiar_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_ficha_familiar');
    }
};
