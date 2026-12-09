<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('prueba_laboratorio', function (Blueprint $table) {
            $table->id('id_prueba');
            $table->unsignedBigInteger('id_chequeo');
            $table->string('tipo', 20);
            $table->string('descripcion_otra', 120)->nullable();
            $table->text('hallazgos')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_chequeo'], 'ix_prueba_laboratorio_id_chequeo');
            $table->foreign(['id_chequeo'], 'prueba_laboratorio_id_chequeo_foreign')->references(['id_chequeo'])->on('chequeo_medico')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prueba_laboratorio');
    }
};
