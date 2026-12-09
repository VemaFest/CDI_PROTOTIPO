<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Esquema de origen: salud. */
    public function up(): void
    {
        Schema::create('examen_fisico', function (Blueprint $table) {
            $table->unsignedBigInteger('id_chequeo')->primary();
            $table->boolean('edema')->default(false);
            $table->boolean('ictericia')->default(false);
            $table->boolean('letargo')->default(false);
            $table->boolean('palidez')->default(false);
            $table->boolean('problema_piel')->default(false);
            $table->text('otra_apariencia')->nullable();
            $table->text('cabeza')->nullable();
            $table->text('torax')->nullable();
            $table->text('abdomen')->nullable();
            $table->text('genitourinario')->nullable();
            $table->text('extremidad')->nullable();
            $table->text('extremidades_superiores')->nullable();
            $table->text('extremidades_inferiores')->nullable();
            $table->text('salud_mental')->nullable();
            $table->text('signos_abuso_negligencia')->nullable();
            $table->text('explicacion_sistemas')->nullable();
            $table->text('desarrollo_motor_grueso')->nullable();
            $table->text('desarrollo_motor_fino')->nullable();
            $table->text('desarrollo_lenguaje')->nullable();
            $table->text('desarrollo_personal_social')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign(['id_chequeo'], 'examen_fisico_id_chequeo_foreign')->references(['id_chequeo'])->on('chequeo_medico')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examen_fisico');
    }
};
