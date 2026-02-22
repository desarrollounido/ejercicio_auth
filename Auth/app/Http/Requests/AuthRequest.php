<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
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
        return [

            // Validación del campo email
            'email' => [

                // bail: detiene la validación en el primer error encontrado
                // evita validar reglas innecesarias y mejora rendimiento/seguridad
                'bail',

                // El campo es obligatorio
                'required',

                // Debe ser texto
                'string',

                // Valida formato de correo usando RFC y DNS (más estricto)
                'email:rfc,dns',

                // Longitud máxima permitida
                'max:255',
            ],

            // Validación del campo password
            'password' => [

                // Detiene validación al primer fallo
                'bail',

                // Campo obligatorio
                'required',

                // Debe ser texto
                'string',

                // Longitud mínima de contraseña
                'min:8',

                // Longitud máxima permitida
                'max:64',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // Mensajes para el campo email
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.string' => 'El correo electrónico debe ser una cadena de texto.',
            'email.email' => 'El correo electrónico debe ser una dirección válida (formato RFC y dominio existente).',
            'email.max' => 'El correo electrónico no puede superar los 255 caracteres.',

            // Mensajes para el campo password
            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser una cadena de texto.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.max' => 'La contraseña no puede superar los 64 caracteres.',
        ];
    }
}
