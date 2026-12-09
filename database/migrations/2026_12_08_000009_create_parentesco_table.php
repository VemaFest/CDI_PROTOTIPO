<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: admisiones. */
    public function up(): void
    {
        Schema::create('parentesco', function (Blueprint $table) {
            $table->id('id_parentesco');
            $table->string('nombre_parentesco', 50);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['nombre_parentesco'], 'parentesco_nombre_parentesco_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parentesco');
    }
};
