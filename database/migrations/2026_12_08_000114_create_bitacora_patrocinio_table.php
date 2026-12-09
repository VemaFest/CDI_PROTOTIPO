<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('bitacora_patrocinio', function (Blueprint $table) {
            $table->id('id_bitacora_patrocinio');
            $table->unsignedBigInteger('id_patrocinio');
            $table->unsignedBigInteger('id_estado_anterior')->nullable();
            $table->unsignedBigInteger('id_estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['id_patrocinio'], 'ix_bitacora_patrocinio_id_patrocinio');
            $table->index(['id_estado_anterior'], 'ix_bitacora_patrocinio_id_estado_anterior');
            $table->index(['id_estado_nuevo'], 'ix_bitacora_patrocinio_id_estado_nuevo');
            $table->index(['id_usuario'], 'ix_bitacora_patrocinio_id_usuario');
            $table->foreign(['id_patrocinio'], 'bitacora_patrocinio_id_patrocinio_foreign')->references(['id_patrocinio'])->on('patrocinio')->restrictOnDelete();
            $table->foreign(['id_estado_anterior'], 'bitacora_patrocinio_id_estado_anterior_foreign')->references(['id_estado_patrocinio'])->on('estado_patrocinio')->restrictOnDelete();
            $table->foreign(['id_estado_nuevo'], 'bitacora_patrocinio_id_estado_nuevo_foreign')->references(['id_estado_patrocinio'])->on('estado_patrocinio')->restrictOnDelete();
            $table->foreign(['id_usuario'], 'bitacora_patrocinio_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_patrocinio');
    }
};
