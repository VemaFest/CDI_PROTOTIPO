<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('interes_tarea', function (Blueprint $table) {
            $table->id('id_interes');
            $table->unsignedBigInteger('id_ficha');
            $table->string('categoria', 30);
            $table->string('descripcion', 200);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_ficha'], 'ix_interes_tarea_id_ficha');
            $table->foreign(['id_ficha'], 'interes_tarea_id_ficha_foreign')->references(['id_ficha'])->on('ficha_familiar')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interes_tarea');
    }
};
