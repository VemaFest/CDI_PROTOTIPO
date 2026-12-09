<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('reconocimiento', function (Blueprint $table) {
            $table->id('id_reconocimiento');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_periodo');
            $table->string('nombre', 150);
            $table->date('fecha_reconocimiento');
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_participante'], 'ix_reconocimiento_id_participante');
            $table->index(['id_periodo'], 'ix_reconocimiento_id_periodo');
            $table->index(['id_usuario_registro'], 'ix_reconocimiento_id_usuario_registro');
            $table->foreign(['id_participante'], 'reconocimiento_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_periodo'], 'reconocimiento_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'reconocimiento_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reconocimiento');
    }
};
