<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('chequeo_sistema', function (Blueprint $table) {
            $table->id('id_chequeo_sistema');
            $table->unsignedBigInteger('id_chequeo');
            $table->unsignedBigInteger('id_sistema');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_chequeo', 'id_sistema'], 'chequeo_sistema_id_chequeo_id_sistema_unique');
            $table->index(['id_sistema'], 'ix_chequeo_sistema_id_sistema');
            $table->foreign(['id_chequeo'], 'chequeo_sistema_id_chequeo_foreign')->references(['id_chequeo'])->on('chequeo_medico')->restrictOnDelete();
            $table->foreign(['id_sistema'], 'chequeo_sistema_id_sistema_foreign')->references(['id_sistema'])->on('sistema_corporal')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chequeo_sistema');
    }
};
