<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('horario_seccion', function (Blueprint $table) {
            $table->id('id_horario');
            $table->unsignedBigInteger('id_seccion');
            $table->smallInteger('dia_semana');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->date('vigente_desde');
            $table->date('vigente_hasta')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_seccion'], 'ix_horario_seccion_id_seccion');
            $table->foreign(['id_seccion'], 'horario_seccion_id_seccion_foreign')->references(['id_seccion'])->on('seccion')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horario_seccion');
    }
};
