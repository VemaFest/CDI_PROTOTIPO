<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('miembro_hogar', function (Blueprint $table) {
            $table->id('id_miembro');
            $table->unsignedBigInteger('id_ficha');
            $table->string('nombre', 150);
            $table->string('rol', 50);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_ficha'], 'ix_miembro_hogar_id_ficha');
            $table->foreign(['id_ficha'], 'miembro_hogar_id_ficha_foreign')->references(['id_ficha'])->on('ficha_familiar')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('miembro_hogar');
    }
};
