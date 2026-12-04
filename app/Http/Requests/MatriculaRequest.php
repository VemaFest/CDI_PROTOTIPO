<?php

namespace App\Http\Requests;

use App\Models\Ingreso;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/** Código y correlativo del participante (RF-03). Formato y unicidad son supuestos: cuestión pendiente de CU-04.1. */
class MatriculaRequest extends FormRequest
{
    /**
     * Sin inicio de sesión en el prototipo: el actor se asume autorizado.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:20'],
            'correlativo' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $matriculas = collect(Ingreso::cargar()['expedientes'])->pluck('matricula')->filter();

                if (! $validator->errors()->has('codigo') && $matriculas->contains('codigo', $this->string('codigo')->toString())) {
                    $validator->errors()->add('codigo', 'Ese código ya pertenece a otra matrícula.');
                }

                if (! $validator->errors()->has('correlativo') && $matriculas->contains('correlativo', $this->integer('correlativo'))) {
                    $validator->errors()->add('correlativo', 'Ese correlativo ya pertenece a otra matrícula.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return Ingreso::MENSAJES_DE_VALIDACION;
    }
}
