<?php

namespace Database\Factories;

use App\Models\DocumentoSolicitud;
use App\Models\SolicitudReembolso;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentoSolicitud>
 */
class DocumentoSolicitudFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_solicitud_reembolso' => SolicitudReembolso::factory(),
            'version' => 1,
            'ruta_pdf' => 'pruebas/'.fake()->uuid().'.pdf',
            'fecha_carga' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_carga' => User::factory(),
            'id_evento_envio' => null,
        ];
    }
}
