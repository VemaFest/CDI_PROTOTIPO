<?php

namespace App\Http\Requests;

use App\Models\Ingreso;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Solicitud de ingreso: tablas persona (candidato y cuidador), vinculo_familiar, hogar y solicitud. */
class SolicitudRequest extends FormRequest
{
    /** El acceso lo controla el middleware de la ruta. */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        $nombre = ['required', 'string', 'max:50'];
        $opcional = ['nullable', 'string', 'max:50'];
        $activo = fn (string $tabla, string $columna) => Rule::exists($tabla, $columna)->whereNull('deleted_at');

        return [
            'correlativo' => ['required', 'string', 'max:30', Rule::unique('solicitud', 'correlativo')->where('id_convocatoria', Ingreso::convocatoriaActual()?->id_convocatoria)],
            'fecha_recepcion' => ['required', 'date', 'before_or_equal:today'],

            'dni' => ['nullable', 'digits:13'],
            'primer_nombre' => $nombre,
            'segundo_nombre' => $opcional,
            'primer_apellido' => $nombre,
            'segundo_apellido' => $opcional,
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            'id_sexo' => ['nullable', $activo('sexo', 'id_sexo')],

            'cuidador_dni' => ['nullable', 'digits:13', 'different:dni'],
            'cuidador_primer_nombre' => $nombre,
            'cuidador_segundo_nombre' => $opcional,
            'cuidador_primer_apellido' => $nombre,
            'cuidador_segundo_apellido' => $opcional,
            'cuidador_telefono' => ['nullable', 'string', 'max:25'],
            'id_parentesco' => ['required', $activo('parentesco', 'id_parentesco')],

            'id_comunidad' => ['required', $activo('comunidad', 'id_comunidad')],
            'direccion' => ['required', 'string', 'max:500'],
            'minutos_traslado' => ['nullable', 'integer', 'between:0,600'],
            'valoracion_espiritual' => ['nullable', 'integer', 'between:1,10'],
            'id_colaborador_receptor' => ['required', $activo('colaborador', 'id_colaborador')],
        ];
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $yaSolicito = $this->filled('dni') && Ingreso::solicitudes()->contains(fn ($s): bool => $s->candidato->dni === $this->input('dni'));

                if ($yaSolicito) {
                    $validator->errors()->add('dni', 'Este candidato ya tiene una solicitud en la convocatoria.');
                }
            },
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return Ingreso::MENSAJES_DE_VALIDACION;
    }
}
