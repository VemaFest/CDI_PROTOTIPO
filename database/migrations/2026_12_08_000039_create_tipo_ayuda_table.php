<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('tipo_ayuda', function (Blueprint $table) {
            $table->id('id_tipo_ayuda');
            $table->string('nombre', 100);
            $table->boolean('activo')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['nombre'], 'tipo_ayuda_nombre_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipo_ayuda');
    }
};
