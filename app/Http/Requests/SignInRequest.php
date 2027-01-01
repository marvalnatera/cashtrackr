<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SignInRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    // modificar los nombres de los campos para que se muestren en español en los mensajes de error
    public function attributes(): array
    {
        return [
            'password' => 'contraseña',
            'email' => 'correo electrónico',
        ];
    }

    // Modificar mensajes de error
    public function messages(): array
    {
        return [
            'email.required' => 'El campo :attribute es obligatorio.',
            'email.email' => 'El campo :attribute debe ser una dirección de correo electrónico válida.',
            'email.exists' => 'El :attribute no está registrado en nuestra base de datos.',
            'password.required' => 'El campo :attribute es obligatorio.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required'],
        ];
    }
}
