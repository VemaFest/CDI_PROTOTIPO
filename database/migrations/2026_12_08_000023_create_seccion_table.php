<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('seccion', function (Blueprint $table) {
            $table->id('id_seccion');
            $table->unsignedBigInteger('id_grupo');
            $table->unsignedBigInteger('id_periodo');
            $table->string('letra', 5);
            $table->smallInteger('cupo_maximo')->default(32);
            $table->dateTime('fecha_apertura');
            $table->dateTime('fecha_cierre')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_grupo', 'id_periodo', 'letra'], 'seccion_id_grupo_id_periodo_letra_unique');
            $table->unique(['id_seccion', 'id_periodo'], 'seccion_id_seccion_id_periodo_unique');
            $table->index(['id_periodo'], 'ix_seccion_id_periodo');
            $table->foreign(['id_grupo'], 'seccion_id_grupo_foreign')->references(['id_grupo'])->on('grupo')->restrictOnDelete();
            $table->foreign(['id_periodo'], 'seccion_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seccion');
    }
};
