<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('tutor_seccion', function (Blueprint $table) {
            $table->id('id_tutor_seccion');
            $table->unsignedBigInteger('id_seccion');
            $table->unsignedBigInteger('id_colaborador');
            $table->dateTime('vigente_desde');
            $table->dateTime('vigente_hasta')->nullable();
            $table->text('motivo_cambio')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_seccion'], 'ix_tutor_seccion_id_seccion');
            $table->index(['id_colaborador'], 'ix_tutor_seccion_id_colaborador');
            $table->foreign(['id_seccion'], 'tutor_seccion_id_seccion_foreign')->references(['id_seccion'])->on('seccion')->restrictOnDelete();
            $table->foreign(['id_colaborador'], 'tutor_seccion_id_colaborador_foreign')->references(['id_colaborador'])->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_seccion');
    }
};
