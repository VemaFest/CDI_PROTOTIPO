<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('adjunto_salud', function (Blueprint $table) {
            $table->id('id_adjunto');
            $table->unsignedBigInteger('id_chequeo')->nullable();
            $table->unsignedBigInteger('id_prueba')->nullable();
            $table->unsignedBigInteger('id_atencion')->nullable();
            $table->unsignedBigInteger('id_caso')->nullable();
            $table->string('nombre', 150);
            $table->text('ruta_archivo');
            $table->dateTime('fecha_carga');
            $table->unsignedBigInteger('id_usuario_carga');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_chequeo'], 'ix_adjunto_salud_id_chequeo');
            $table->index(['id_prueba'], 'ix_adjunto_salud_id_prueba');
            $table->index(['id_atencion'], 'ix_adjunto_salud_id_atencion');
            $table->index(['id_caso'], 'ix_adjunto_salud_id_caso');
            $table->index(['id_usuario_carga'], 'ix_adjunto_salud_id_usuario_carga');
            $table->foreign(['id_chequeo'], 'adjunto_salud_id_chequeo_foreign')->references(['id_chequeo'])->on('chequeo_medico')->restrictOnDelete();
            $table->foreign(['id_prueba'], 'adjunto_salud_id_prueba_foreign')->references(['id_prueba'])->on('prueba_laboratorio')->restrictOnDelete();
            $table->foreign(['id_atencion'], 'adjunto_salud_id_atencion_foreign')->references(['id_atencion'])->on('atencion')->restrictOnDelete();
            $table->foreign(['id_caso'], 'adjunto_salud_id_caso_foreign')->references(['id_caso'])->on('caso_proteccion')->restrictOnDelete();
            $table->foreign(['id_usuario_carga'], 'adjunto_salud_id_usuario_carga_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adjunto_salud');
    }
};
