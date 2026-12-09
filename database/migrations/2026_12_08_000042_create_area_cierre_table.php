<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('area_cierre', function (Blueprint $table) {
            $table->id('id_area');
            $table->string('nombre', 100);
            $table->boolean('activa')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['nombre'], 'area_cierre_nombre_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('area_cierre');
    }
};
