<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: seguridad. */
    public function up(): void
    {
        Schema::create('permiso', function (Blueprint $table) {
            $table->id('id_permiso');
            $table->unsignedBigInteger('id_modulo');
            $table->string('operacion', 15);
            $table->text('descripcion')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_modulo', 'operacion'], 'permiso_id_modulo_operacion_unique');
            $table->foreign(['id_modulo'], 'permiso_id_modulo_foreign')->references(['id_modulo'])->on('modulo')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permiso');
    }
};
