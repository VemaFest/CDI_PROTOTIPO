<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('movimiento_carta', function (Blueprint $table) {
            $table->id('id_movimiento');
            $table->unsignedBigInteger('id_carta');
            $table->string('etapa', 15);
            $table->date('fecha_movimiento');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_carta', 'etapa'], 'movimiento_carta_id_carta_etapa_unique');
            $table->index(['id_usuario_registro'], 'ix_movimiento_carta_id_usuario_registro');
            $table->foreign(['id_carta'], 'movimiento_carta_id_carta_foreign')->references(['id_carta'])->on('carta')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'movimiento_carta_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimiento_carta');
    }
};
