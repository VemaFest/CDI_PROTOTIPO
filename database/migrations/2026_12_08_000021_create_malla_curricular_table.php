<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('malla_curricular', function (Blueprint $table) {
            $table->id('id_malla');
            $table->unsignedBigInteger('id_programa');
            $table->string('nombre', 150);
            $table->string('version', 60);
            $table->smallInteger('edad_minima');
            $table->smallInteger('edad_maxima');
            $table->text('descripcion')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_programa', 'nombre', 'version'], 'malla_curricular_id_programa_nombre_version_unique');
            $table->foreign(['id_programa'], 'malla_curricular_id_programa_foreign')->references(['id_programa'])->on('programa')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('malla_curricular');
    }
};
