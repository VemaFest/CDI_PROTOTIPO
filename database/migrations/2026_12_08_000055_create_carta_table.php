<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('carta', function (Blueprint $table) {
            $table->id('id_carta');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_patrocinador');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_carta', 'id_participante'], 'carta_id_carta_id_participante_unique');
            $table->index(['id_participante'], 'ix_carta_id_participante');
            $table->index(['id_patrocinador'], 'ix_carta_id_patrocinador');
            $table->foreign(['id_participante'], 'carta_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_patrocinador'], 'carta_id_patrocinador_foreign')->references(['id_patrocinador'])->on('patrocinador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carta');
    }
};
