<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: participantes. */
    public function up(): void
    {
        Schema::create('ficha_familiar', function (Blueprint $table) {
            $table->id('id_ficha');
            $table->unsignedBigInteger('id_participante');
            $table->unsignedBigInteger('id_estado_ficha_familiar');
            $table->dateTime('fecha_registro');
            $table->date('fecha_actualizacion')->nullable();
            $table->unsignedBigInteger('id_usuario_registro');
            $table->string('nombre_preferido', 100)->nullable();
            $table->text('direccion_actual')->nullable();
            $table->string('grado_escolar', 60)->nullable();
            $table->string('asignatura_favorita', 100)->nullable();
            $table->decimal('peso_kg', 5, 2)->nullable();
            $table->decimal('talla_cm', 5, 1)->nullable();
            $table->string('afiliacion_religiosa', 100)->nullable();
            $table->boolean('confiesa_jesus')->nullable();
            $table->text('comentarios')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_ficha', 'id_participante'], 'ficha_familiar_id_ficha_id_participante_unique');
            $table->index(['id_participante'], 'ix_ficha_familiar_id_participante');
            $table->index(['id_estado_ficha_familiar'], 'ix_ficha_familiar_id_estado_ficha_familiar');
            $table->index(['id_usuario_registro'], 'ix_ficha_familiar_id_usuario_registro');
            $table->foreign(['id_participante'], 'ficha_familiar_id_participante_foreign')->references(['id_participante'])->on('participante')->restrictOnDelete();
            $table->foreign(['id_estado_ficha_familiar'], 'ficha_familiar_id_estado_ficha_familiar_foreign')->references(['id_estado_ficha_familiar'])->on('estado_ficha_familiar')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'ficha_familiar_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ficha_familiar');
    }
};
