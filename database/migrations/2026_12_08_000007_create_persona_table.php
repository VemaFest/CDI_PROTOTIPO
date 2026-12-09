<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('persona', function (Blueprint $table) {
            $table->id('id_persona');
            $table->string('dni', 13)->nullable();
            $table->string('primer_nombre', 50);
            $table->string('segundo_nombre', 50)->nullable();
            $table->string('primer_apellido', 50);
            $table->string('segundo_apellido', 50)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->unsignedBigInteger('id_sexo')->nullable();
            $table->string('telefono', 25)->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['dni'], 'persona_dni_unique');
            $table->index(['id_sexo'], 'ix_persona_id_sexo');
            $table->foreign(['id_sexo'], 'persona_id_sexo_foreign')->references(['id_sexo'])->on('sexo')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persona');
    }
};
