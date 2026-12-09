<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('rutas_archivo', function (Blueprint $table) {
            $table->unsignedBigInteger('id_solicitud')->primary();
            $table->text('foto_participante')->nullable();
            $table->text('archivo_ppi')->nullable();
            $table->text('foto_vivienda')->nullable();
            $table->dateTime('carga_foto_participante_en')->nullable();
            $table->dateTime('carga_archivo_ppi_en')->nullable();
            $table->dateTime('carga_foto_vivienda_en')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign(['id_solicitud'], 'rutas_archivo_id_solicitud_foreign')->references(['id_solicitud'])->on('entrevista')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutas_archivo');
    }
};
