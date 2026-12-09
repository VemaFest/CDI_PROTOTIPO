<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: seguridad. */
    public function up(): void
    {
        Schema::create('rol_permiso', function (Blueprint $table) {
            $table->id('id_rol_permiso');
            $table->unsignedBigInteger('id_rol');
            $table->unsignedBigInteger('id_permiso');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_rol', 'id_permiso'], 'rol_permiso_id_rol_id_permiso_unique');
            $table->index(['id_permiso'], 'ix_rol_permiso_id_permiso');
            $table->foreign(['id_rol'], 'rol_permiso_id_rol_foreign')->references(['id_rol'])->on('rol')->restrictOnDelete();
            $table->foreign(['id_permiso'], 'rol_permiso_id_permiso_foreign')->references(['id_permiso'])->on('permiso')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rol_permiso');
    }
};
