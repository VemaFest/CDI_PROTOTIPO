<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: seguridad. */
    public function up(): void
    {
        Schema::create('bitacora', function (Blueprint $table) {
            $table->id('id_bitacora');
            $table->string('tabla', 63);
            $table->string('id_registro', 191);
            $table->string('operacion', 20);
            $table->json('datos_anteriores')->nullable();
            $table->json('datos_nuevos')->nullable();
            $table->unsignedBigInteger('id_usuario')->nullable();
            $table->dateTime('registrado_en')->useCurrent();

            $table->index(['tabla', 'id_registro'], 'ix_bitacora_registro');
            $table->index(['registrado_en'], 'ix_bitacora_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora');
    }
};
