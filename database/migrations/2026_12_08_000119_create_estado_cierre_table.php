<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('estado_cierre', function (Blueprint $table) {
            $table->id('id_estado_cierre');
            $table->string('nombre_estado', 80);
            $table->softDeletes();

            $table->unique(['nombre_estado'], 'estado_cierre_nombre_estado_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estado_cierre');
    }
};
