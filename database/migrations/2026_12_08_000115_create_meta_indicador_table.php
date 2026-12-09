<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('meta_indicador', function (Blueprint $table) {
            $table->id('id_meta');
            $table->unsignedBigInteger('id_indicador');
            $table->unsignedBigInteger('id_periodo');
            $table->decimal('meta_porcentaje', 5, 2);
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_indicador', 'id_periodo'], 'meta_indicador_id_indicador_id_periodo_unique');
            $table->index(['id_periodo'], 'ix_meta_indicador_id_periodo');
            $table->index(['id_usuario_registro'], 'ix_meta_indicador_id_usuario_registro');
            $table->foreign(['id_indicador'], 'meta_indicador_id_indicador_foreign')->references(['id_indicador'])->on('indicador')->restrictOnDelete();
            $table->foreign(['id_periodo'], 'meta_indicador_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'meta_indicador_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meta_indicador');
    }
};
