<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReporteNotasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'codigo_asignatura' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9-_]+$/',
                Rule::exists('asignaturas', 'codigo')
            ],
            'codigo_docente' => [
                'required', 
                'string',
                'max:20',
                'regex:/^[A-Z0-9-_]+$/',
                Rule::exists('docentes', 'codigo')
            ],
            'seccion_id' => [
                'required',
                'integer',
                'min:1',
                Rule::exists('secciones', 'id')
            ],
            'periodo_id' => [
                'required',
                'integer', 
                'min:1',
                Rule::exists('periodos', 'id')
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'codigo_asignatura.required' => 'El código de asignatura es obligatorio.',
            'codigo_asignatura.regex' => 'El código de asignatura contiene caracteres inválidos.',
            'codigo_asignatura.exists' => 'La asignatura no existe.',
            'codigo_docente.required' => 'El código de docente es obligatorio.',
            'codigo_docente.regex' => 'El código de docente contiene caracteres inválidos.',
            'codigo_docente.exists' => 'El docente no existe.',
            'seccion_id.required' => 'El ID de sección es obligatorio.',
            'seccion_id.exists' => 'La sección no existe.',
            'periodo_id.required' => 'El ID de período es obligatorio.',
            'periodo_id.exists' => 'El período no existe.',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'codigo_asignatura' => $this->route('codigo_asignatura'),
            'codigo_docente' => $this->route('codigo_docente'),
            'seccion_id' => (int) $this->route('seccion_id'),
            'periodo_id' => (int) $this->route('periodo_id'),
        ]);
    }
}