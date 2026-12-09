<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: seguridad. */
    public function up(): void
    {
        Schema::create('usuario_rol', function (Blueprint $table) {
            $table->id('id_usuario_rol');
            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_rol');
            $table->dateTime('asignado_en');
            $table->unsignedBigInteger('id_usuario_asigna');
            $table->dateTime('revocado_en')->nullable();
            $table->unsignedBigInteger('id_usuario_revoca')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_usuario'], 'ix_usuario_rol_id_usuario');
            $table->index(['id_rol'], 'ix_usuario_rol_id_rol');
            $table->index(['id_usuario_asigna'], 'ix_usuario_rol_id_usuario_asigna');
            $table->index(['id_usuario_revoca'], 'ix_usuario_rol_id_usuario_revoca');
            $table->foreign(['id_usuario'], 'usuario_rol_id_usuario_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
            $table->foreign(['id_rol'], 'usuario_rol_id_rol_foreign')->references(['id_rol'])->on('rol')->restrictOnDelete();
            $table->foreign(['id_usuario_asigna'], 'usuario_rol_id_usuario_asigna_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
            $table->foreign(['id_usuario_revoca'], 'usuario_rol_id_usuario_revoca_foreign')->references(['id_users'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_rol');
    }
};
