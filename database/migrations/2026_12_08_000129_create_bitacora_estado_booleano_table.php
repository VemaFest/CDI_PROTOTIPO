<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: seguridad. */
    public function up(): void
    {
        Schema::create('bitacora_estado_booleano', function (Blueprint $table) {
            $table->id('id_bitacora_estado_booleano');
            $table->string('tabla', 63);
            $table->string('id_registro', 191);
            $table->boolean('estado_anterior')->nullable();
            $table->boolean('estado_nuevo');
            $table->dateTime('fecha_cambio')->useCurrent();
            $table->unsignedBigInteger('id_usuario');
            $table->text('observaciones')->nullable();

            $table->index(['tabla', 'id_registro'], 'ix_bitacora_estado_booleano_registro');
            $table->index(['fecha_cambio'], 'ix_bitacora_estado_booleano_fecha');
            $table->index(['id_usuario'], 'ix_bitacora_estado_booleano_id_usuario');
            $table->foreign(['id_usuario'], 'bitacora_estado_booleano_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_estado_booleano');
    }
};
