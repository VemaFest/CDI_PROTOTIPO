<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: reportes. */
    public function up(): void
    {
        Schema::create('cierre_periodo', function (Blueprint $table) {
            $table->id('id_cierre');
            $table->unsignedBigInteger('id_periodo');
            $table->dateTime('fecha_apertura');
            $table->unsignedBigInteger('id_usuario_apertura');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_periodo'], 'cierre_periodo_id_periodo_unique');
            $table->index(['id_usuario_apertura'], 'ix_cierre_periodo_id_usuario_apertura');
            $table->foreign(['id_periodo'], 'cierre_periodo_id_periodo_foreign')->references(['id_periodo'])->on('periodo')->restrictOnDelete();
            $table->foreign(['id_usuario_apertura'], 'cierre_periodo_id_usuario_apertura_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cierre_periodo');
    }
};
