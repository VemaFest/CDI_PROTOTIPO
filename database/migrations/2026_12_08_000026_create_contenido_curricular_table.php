<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('contenido_curricular', function (Blueprint $table) {
            $table->id('id_contenido');
            $table->unsignedBigInteger('id_malla');
            $table->string('tipo', 15);
            $table->string('tema', 200);
            $table->text('objetivo');
            $table->smallInteger('orden_leccion')->nullable();
            $table->text('descripcion')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_malla', 'orden_leccion'], 'contenido_curricular_id_malla_orden_leccion_unique');
            $table->foreign(['id_malla'], 'contenido_curricular_id_malla_foreign')->references(['id_malla'])->on('malla_curricular')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contenido_curricular');
    }
};
