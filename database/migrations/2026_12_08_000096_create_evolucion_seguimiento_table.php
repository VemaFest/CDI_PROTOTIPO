<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('evolucion_seguimiento', function (Blueprint $table) {
            $table->id('id_evolucion');
            $table->unsignedBigInteger('id_seguimiento');
            $table->date('fecha_evolucion');
            $table->text('observacion');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_seguimiento'], 'ix_evolucion_seguimiento_id_seguimiento');
            $table->index(['id_usuario_registro'], 'ix_evolucion_seguimiento_id_usuario_registro');
            $table->foreign(['id_seguimiento'], 'evolucion_seguimiento_id_seguimiento_foreign')->references(['id_seguimiento'])->on('seguimiento_salud')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'evolucion_seguimiento_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evolucion_seguimiento');
    }
};
