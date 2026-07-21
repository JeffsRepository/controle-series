<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class CadastrarUsuarioStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:6', 'string']
        ];
    }

    #[Override]
    public function messages()
    {
        return [

            'name.required' => 'O campo nome é obrigatório',
            'name.string' => 'O campo nome tem que ser no formato texto',
            'name.min' => 'O campo nome requer pelo menos :min caracteres',

            'email.required' => 'O campo email é obrigatório',
            'email.email' => 'O campo email precisa ser válido',
            
            'password.required' => 'O campo senha é obrigatório',
            'password.confirmed' => 'A confirmação da senha não confere',
            'password.min' => 'O campo senha requer no minimo :min caracteres'

        ];
    }
}
