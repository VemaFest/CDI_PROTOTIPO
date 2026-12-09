<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('vacuna', function (Blueprint $table) {
            $table->id('id_vacuna');
            $table->string('codigo', 5);
            $table->string('nombre', 100);
            $table->boolean('activa')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['codigo'], 'vacuna_codigo_unique');
            $table->unique(['nombre'], 'vacuna_nombre_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacuna');
    }
};
