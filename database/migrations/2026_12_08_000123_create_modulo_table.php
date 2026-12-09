<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: seguridad. */
    public function up(): void
    {
        Schema::create('modulo', function (Blueprint $table) {
            $table->id('id_modulo');
            $table->string('codigo', 40);
            $table->string('nombre', 120);
            $table->smallInteger('proceso');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['codigo'], 'modulo_codigo_unique');
            $table->unique(['proceso'], 'modulo_proceso_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modulo');
    }
};
