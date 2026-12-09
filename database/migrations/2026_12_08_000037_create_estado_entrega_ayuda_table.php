<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('estado_entrega_ayuda', function (Blueprint $table) {
            $table->id('id_estado_entrega_ayuda');
            $table->string('codigo', 30);
            $table->string('nombre', 80);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['codigo'], 'estado_entrega_ayuda_codigo_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estado_entrega_ayuda');
    }
};
