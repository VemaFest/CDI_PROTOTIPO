<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('recurso_contenido', function (Blueprint $table) {
            $table->id('id_recurso');
            $table->unsignedBigInteger('id_contenido');
            $table->string('tipo', 15);
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->text('ruta_archivo')->nullable();
            $table->decimal('cantidad', 10, 2)->nullable();
            $table->string('unidad_medida', 40)->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_contenido'], 'ix_recurso_contenido_id_contenido');
            $table->foreign(['id_contenido'], 'recurso_contenido_id_contenido_foreign')->references(['id_contenido'])->on('contenido_curricular')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurso_contenido');
    }
};
