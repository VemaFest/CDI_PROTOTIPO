<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('estado_solicitud_reembolso', function (Blueprint $table) {
            $table->id('id_estado_solicitud_reembolso');
            $table->string('codigo', 30);
            $table->string('nombre', 80);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['codigo'], 'estado_solicitud_reembolso_codigo_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estado_solicitud_reembolso');
    }
};
