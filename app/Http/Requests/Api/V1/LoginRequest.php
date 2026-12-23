<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nomeUtilizador' => ['required', 'string', 'max:50'],
            'senha' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomeUtilizador.required' => 'O nome de utilizador é obrigatório.',
            'nomeUtilizador.string' => 'O nome de utilizador deve ser um texto válido.',
            'nomeUtilizador.max' => 'O nome de utilizador não pode exceder 50 caracteres.',
            'senha.required' => 'A senha é obrigatória.',
            'senha.string' => 'A senha deve ser um texto válido.',
        ];
    }
}
