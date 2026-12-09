<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('seccion_malla', function (Blueprint $table) {
            $table->id('id_seccion_malla');
            $table->unsignedBigInteger('id_seccion');
            $table->unsignedBigInteger('id_malla');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_seccion', 'id_malla'], 'seccion_malla_id_seccion_id_malla_unique');
            $table->index(['id_malla'], 'ix_seccion_malla_id_malla');
            $table->foreign(['id_seccion'], 'seccion_malla_id_seccion_foreign')->references(['id_seccion'])->on('seccion')->restrictOnDelete();
            $table->foreign(['id_malla'], 'seccion_malla_id_malla_foreign')->references(['id_malla'])->on('malla_curricular')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seccion_malla');
    }
};
