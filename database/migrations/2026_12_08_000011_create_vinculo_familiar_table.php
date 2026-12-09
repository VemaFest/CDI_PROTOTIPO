<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('vinculo_familiar', function (Blueprint $table) {
            $table->id('id_vinculo_familiar');
            $table->unsignedBigInteger('id_candidato');
            $table->dateTime('vigente_desde');
            $table->unsignedBigInteger('id_hogar');
            $table->unsignedBigInteger('id_cuidador');
            $table->unsignedBigInteger('id_parentesco');
            $table->dateTime('vigente_hasta')->nullable();
            $table->text('motivo_cambio')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_candidato', 'vigente_desde'], 'vinculo_familiar_id_candidato_vigente_desde_unique');
            $table->index(['id_hogar'], 'ix_vinculo_familiar_id_hogar');
            $table->index(['id_cuidador'], 'ix_vinculo_familiar_id_cuidador');
            $table->index(['id_parentesco'], 'ix_vinculo_familiar_id_parentesco');
            $table->foreign(['id_candidato'], 'vinculo_familiar_id_candidato_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
            $table->foreign(['id_hogar'], 'vinculo_familiar_id_hogar_foreign')->references(['id_hogar'])->on('hogar')->restrictOnDelete();
            $table->foreign(['id_cuidador'], 'vinculo_familiar_id_cuidador_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
            $table->foreign(['id_parentesco'], 'vinculo_familiar_id_parentesco_foreign')->references(['id_parentesco'])->on('parentesco')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vinculo_familiar');
    }
};
