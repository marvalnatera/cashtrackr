<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password; // Obligatorio para usar la clase Password en las reglas de validación

class SignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El campo nombre es obligatorio.',
            'name.string' => 'El campo nombre debe ser una cadena de texto.',
            'name.max' => 'El campo nombre no debe exceder los 255 caracteres.',
            'name.min' => 'El campo nombre debe tener al menos 3 caracteres.',
            'email.required' => 'El campo correo electrónico es obligatorio.',
            'email.string' => 'El campo correo electrónico debe ser una cadena de texto.',
            'email.email' => 'El campo correo electrónico debe ser una dirección de correo válida.',
            'email.max' => 'El campo correo electrónico no debe exceder los 255 caracteres.',
            'email.unique' => 'El correo electrónico ya está en uso.',
            'password.required' => 'El campo contraseña es obligatorio.',
            'password.string' => 'El campo contraseña debe ser una cadena de texto.',
            'password.min' => 'El campo contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'password.mixedCase' => 'La contraseña debe contener al menos una letra mayúscula y una letra minúscula.',
            'password.numbers' => 'La contraseña debe contener al menos un número.',
            'password.symbols' => 'La contraseña debe contener al menos un símbolo.',
            'password.uncompromised' => 'La contraseña ha sido comprometida en una filtración de datos. Por favor, elige una contraseña diferente.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        //Nota: Se puede usar la sintaxis de array o la sintaxis de cadena para definir las reglas de validación. Ambas son válidas y funcionan de la misma manera. La sintaxis de array es más legible y permite agregar comentarios, mientras que la sintaxis de cadena es más concisa.
        // return [
        //     'name' => 'required|string|max:255|min:3',
        //     'email' => 'required|string|email|max:255',
        //     'password' => 'required|confirmed|string| 
        //     Password::min(8)
        //         ->letters()
        //         ->mixedCase()
        //         ->numbers()
        //         ->symbols()
        //         ->uncompromised(),',
        // ];

        // Nota: se debe usar la sintaxis de array para definir las reglas de validación, ya que permite agregar comentarios y es más legible. La sintaxis de cadena es más concisa, pero no permite agregar comentarios y puede ser menos legible.
        return [
            'name' => ['required', 'string', 'max:255', 'min:3'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'string', 
                Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()],
        ];
    }
}
