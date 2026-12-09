<?php

namespace App\Http\Requests;

use App\Models\Ingreso;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/** Datos de la matrícula (tabla participante, RF-03). El formato del código es una cuestión pendiente de CU-04.1. */
class MatriculaRequest extends FormRequest
{
    /** El acceso lo controla el middleware de la ruta. */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'codigo_participante' => ['required', 'string', 'max:30', 'unique:participante,codigo_participante'],
            'correlativo_matricula' => ['required', 'string', 'max:30', 'unique:participante,correlativo_matricula'],
            'fecha_matricula' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            ...Ingreso::MENSAJES_DE_VALIDACION,
            'codigo_participante.unique' => 'Ese código ya pertenece a otra matrícula.',
            'correlativo_matricula.unique' => 'Ese correlativo ya pertenece a otra matrícula.',
        ];
    }
}
