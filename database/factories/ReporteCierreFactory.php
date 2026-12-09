<?php

namespace Database\Factories;

use App\Models\CierrePeriodo;
use App\Models\ReporteCierre;
use App\Models\TipoReporte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReporteCierre>
 */
class ReporteCierreFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_cierre' => CierrePeriodo::factory(),
            'id_tipo_reporte' => TipoReporte::factory(),
            'id_estado_cierre' => 1,
        ];
    }
}
