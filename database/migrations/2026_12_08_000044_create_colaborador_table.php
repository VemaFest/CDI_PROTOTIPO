<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: seguridad. */
    public function up(): void
    {
        Schema::create('colaborador', function (Blueprint $table) {
            $table->unsignedBigInteger('id_colaborador')->primary();
            $table->string('rtn', 14)->nullable();
            $table->string('correo', 254);
            $table->boolean('activo')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['rtn'], 'colaborador_rtn_unique');
            $table->unique(['correo'], 'colaborador_correo_unique');
            $table->foreign(['id_colaborador'], 'colaborador_id_colaborador_foreign')->references(['id_persona'])->on('persona')->restrictOnDelete();
        });

        // users se crea antes (migración 0001): su FK se agrega cuando ya existe colaborador.
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('id_colaborador')->references('id_colaborador')->on('colaborador')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_colaborador']);
        });

        Schema::dropIfExists('colaborador');
    }
};
