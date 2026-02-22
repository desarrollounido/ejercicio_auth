<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RolRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'nombre_rol' => $isUpdate
                ? 'required|string|unique:roles,nombre_rol,' . $this->route('rol')
                : 'required|string|unique:roles,nombre_rol',
            'descripcion_rol' => $isUpdate
                ? 'nullable|string|unique:roles,descripcion_rol,' . $this->route('rol')
                : 'nullable|string|unique:roles,descripcion_rol',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_rol.required' => 'El nombre del rol es obligatorio.',
            'nombre_rol.string' => 'El nombre del rol debe ser una cadena de texto.',
            'nombre_rol.unique' => 'El nombre del rol ya existe.',
            'descripcion_rol.string' => 'La descripción del rol debe ser una cadena de texto.',
            'descripcion_rol.unique' => 'La descripción del rol ya existe.',
        ];
    }
}
