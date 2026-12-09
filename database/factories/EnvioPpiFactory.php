<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\EnvioPpi;
use App\Models\EstadoEnvioPpi;
use App\Models\Solicitud;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EnvioPpi>
 */
class EnvioPpiFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_solicitud' => Solicitud::factory(),
            'id_estado_envio_ppi' => fn () => EstadoEnvioPpi::query()->inRandomOrder()->value('id_estado_envio_ppi') ?? EstadoEnvioPpi::factory(),
            'fecha_envio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'destinatario' => fake()->safeEmail(),
            'ruta_ppi_enviado' => 'pruebas/'.fake()->uuid().'.pdf',
            'ruta_foto_participante_enviada' => 'pruebas/'.fake()->uuid().'.pdf',
            'ruta_foto_vivienda_enviada' => 'pruebas/'.fake()->uuid().'.pdf',
            'observaciones' => fake()->sentence(),
            'id_colaborador_remitente' => Colaborador::factory(),
        ];
    }
}
