<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class RegisterUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'string', 'max:255' , 'unique:users,email'],
            'password' => ['required', 'string', 'max:8', 'confirmed']
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'name.required' => 'O campo nome não pode ser vazio',
            'email.required' => 'O campo email não pode ser vazio',
            'email.email' => 'Informe um e-mail válido',
            'email.unique' => 'Email já cadastrado',
            'password.required' => 'O campo senha não pode ser vazio',
            'password.max' => 'A senha deve conter até 8 caracteres',
            'password.confirmed' => 'A confirmação da senha não confere'
        ];
    }
}
