<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('parada_ruta', function (Blueprint $table) {
            $table->id('id_parada');
            $table->unsignedBigInteger('id_ruta');
            $table->string('nombre', 150);
            $table->smallInteger('orden');
            $table->boolean('activa')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_ruta', 'orden'], 'parada_ruta_id_ruta_orden_unique');
            $table->foreign(['id_ruta'], 'parada_ruta_id_ruta_foreign')->references(['id_ruta'])->on('ruta')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parada_ruta');
    }
};
