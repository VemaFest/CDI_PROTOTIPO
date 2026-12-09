<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('situacion_padres', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ficha')->primary();
            $table->boolean('padres_juntos')->nullable();
            $table->boolean('padre_vive_con_beneficiario')->nullable();
            $table->boolean('madre_vive_con_beneficiario')->nullable();
            $table->boolean('padre_vivo')->nullable();
            $table->boolean('madre_viva')->nullable();
            $table->text('causa_muerte')->nullable();
            $table->string('labor_padre_cuidador', 150)->nullable();
            $table->string('labor_madre_cuidadora', 150)->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign(['id_ficha'], 'situacion_padres_id_ficha_foreign')->references(['id_ficha'])->on('ficha_familiar')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('situacion_padres');
    }
};
