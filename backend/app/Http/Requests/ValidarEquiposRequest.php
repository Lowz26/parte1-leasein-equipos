<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidarEquiposRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'codigos' => ['required', 'array', 'min:1'],
            'codigos.*' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'codigos.required' => 'El campo codigos es obligatorio.',
            'codigos.array' => 'El campo codigos debe ser una lista.',
            'codigos.min' => 'Debes enviar al menos un código para validar.',
            'codigos.*.string' => 'Cada código debe ser una cadena de texto.',
            'codigos.*.max' => 'Cada código no puede exceder 100 caracteres.',
        ];
    }
}
