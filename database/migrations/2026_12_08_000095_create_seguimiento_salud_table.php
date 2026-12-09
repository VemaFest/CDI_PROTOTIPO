<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('seguimiento_salud', function (Blueprint $table) {
            $table->id('id_seguimiento');
            $table->unsignedBigInteger('id_chequeo')->nullable();
            $table->unsignedBigInteger('id_atencion')->nullable();
            $table->unsignedBigInteger('id_caso')->nullable();
            $table->date('fecha_referencia');
            $table->text('motivo');
            $table->string('destino_referencia', 150)->nullable();
            $table->date('proxima_revision')->nullable();
            $table->unsignedBigInteger('id_estado_seguimiento_salud');
            $table->text('resultado')->nullable();
            $table->date('fecha_cierre')->nullable();
            $table->unsignedBigInteger('id_usuario_responsable');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_chequeo'], 'ix_seguimiento_salud_id_chequeo');
            $table->index(['id_atencion'], 'ix_seguimiento_salud_id_atencion');
            $table->index(['id_caso'], 'ix_seguimiento_salud_id_caso');
            $table->index(['id_estado_seguimiento_salud'], 'ix_seguimiento_salud_id_estado_seguimiento_salud');
            $table->index(['id_usuario_responsable'], 'ix_seguimiento_salud_id_usuario_responsable');
            $table->foreign(['id_chequeo'], 'seguimiento_salud_id_chequeo_foreign')->references(['id_chequeo'])->on('chequeo_medico')->restrictOnDelete();
            $table->foreign(['id_atencion'], 'seguimiento_salud_id_atencion_foreign')->references(['id_atencion'])->on('atencion')->restrictOnDelete();
            $table->foreign(['id_caso'], 'seguimiento_salud_id_caso_foreign')->references(['id_caso'])->on('caso_proteccion')->restrictOnDelete();
            $table->foreign(['id_estado_seguimiento_salud'], 'seguimiento_salud_id_estado_seguimiento_salud_foreign')->references(['id_estado_seguimiento_salud'])->on('estado_seguimiento_salud')->restrictOnDelete();
            $table->foreign(['id_usuario_responsable'], 'seguimiento_salud_id_usuario_responsable_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimiento_salud');
    }
};
