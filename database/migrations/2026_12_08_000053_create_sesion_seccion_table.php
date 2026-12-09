<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('sesion_seccion', function (Blueprint $table) {
            $table->id('id_sesion_seccion');
            $table->unsignedBigInteger('id_sesion');
            $table->unsignedBigInteger('id_seccion');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_sesion', 'id_seccion'], 'sesion_seccion_id_sesion_id_seccion_unique');
            $table->index(['id_seccion'], 'ix_sesion_seccion_id_seccion');
            $table->foreign(['id_sesion'], 'sesion_seccion_id_sesion_foreign')->references(['id_sesion'])->on('sesion')->restrictOnDelete();
            $table->foreign(['id_seccion'], 'sesion_seccion_id_seccion_foreign')->references(['id_seccion'])->on('seccion')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesion_seccion');
    }
};
