<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: ayudas. */
    public function up(): void
    {
        Schema::create('distribucion_ayuda', function (Blueprint $table) {
            $table->id('id_distribucion');
            $table->unsignedBigInteger('id_tipo_ayuda');
            $table->unsignedBigInteger('id_periodo');
            $table->string('descripcion', 200)->nullable();
            $table->dateTime('fecha_registro');
            $table->unsignedBigInteger('id_usuario_registro');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_tipo_ayuda'], 'ix_distribucion_ayuda_id_tipo_ayuda');
            $table->index(['id_periodo'], 'ix_distribucion_ayuda_id_periodo');
            $table->index(['id_usuario_registro'], 'ix_distribucion_ayuda_id_usuario_registro');
            $table->foreign(['id_tipo_ayuda'], 'distribucion_ayuda_id_tipo_ayuda_foreign')->references(['id_tipo_ayuda'])->on('tipo_ayuda')->restrictOnDelete();
            $table->foreign(['id_periodo'], 'distribucion_ayuda_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
            $table->foreign(['id_usuario_registro'], 'distribucion_ayuda_id_usuario_registro_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribucion_ayuda');
    }
};
