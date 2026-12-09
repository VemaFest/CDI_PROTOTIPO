<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('revision_familiar', function (Blueprint $table) {
            $table->id('id_revision');
            $table->unsignedBigInteger('id_participante');
            $table->date('fecha_base');
            $table->date('fecha_programada');
            $table->unsignedBigInteger('id_ficha')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_ficha'], 'revision_familiar_id_ficha_unique');
            $table->unique(['id_revision', 'id_participante'], 'revision_familiar_id_revision_id_participante_unique');
            $table->index(['id_participante'], 'ix_revision_familiar_id_participante');
            $table->index(['id_ficha', 'id_participante'], 'ix_revision_familiar_id_ficha_id_participante');
            $table->foreign(['id_participante'], 'revision_familiar_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_ficha', 'id_participante'], 'revision_familiar_id_ficha_id_participante_foreign')->references(['id_ficha', 'id_participante'])->on('ficha_familiar')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revision_familiar');
    }
};
