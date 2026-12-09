<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('sistema_corporal', function (Blueprint $table) {
            $table->id('id_sistema');
            $table->string('nombre', 60);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['nombre'], 'sistema_corporal_nombre_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sistema_corporal');
    }
};
