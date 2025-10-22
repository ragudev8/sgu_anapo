<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'role_id' => [
                'required',
                'integer',
                'min:1',
                Rule::exists('roles', 'id'),
                function ($_, $value, $fail) {
                    $user = $this->user();
                    $role = \Spatie\Permission\Models\Role::find($value);
                    
                    if (!$role) {
                        $fail('El rol especificado no existe.');
                        return;
                    }
                    
                    if (!$user->hasRole($role->name)) {
                        $fail('No tienes permiso para cambiar a este rol.');
                    }
                }
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'El ID del rol es obligatorio.',
            'role_id.integer' => 'El ID del rol debe ser un número entero.',
            'role_id.min' => 'El ID del rol debe ser mayor a 0.',
            'role_id.exists' => 'El rol especificado no existe.',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'role_id' => (int) $this->route('role_id')
        ]);
    }
}