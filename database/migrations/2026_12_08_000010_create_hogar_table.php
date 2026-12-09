<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('hogar', function (Blueprint $table) {
            $table->id('id_hogar');
            $table->unsignedBigInteger('id_comunidad');
            $table->text('direccion');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_comunidad'], 'ix_hogar_id_comunidad');
            $table->foreign(['id_comunidad'], 'hogar_id_comunidad_foreign')->references(['id_comunidad'])->on('comunidad')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hogar');
    }
};
