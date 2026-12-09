<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('estado_caso_proteccion', function (Blueprint $table) {
            $table->id('id_estado_caso_proteccion');
            $table->string('codigo', 30);
            $table->string('nombre', 80);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['codigo'], 'estado_caso_proteccion_codigo_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estado_caso_proteccion');
    }
};
