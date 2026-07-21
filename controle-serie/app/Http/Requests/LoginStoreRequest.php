<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class LoginStoreRequest extends FormRequest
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
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6']
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'name.required' => 'O campo nome não pode ser vazio',
            'email.required' => 'O campo email não pode ser vazio',
            'password.required' => 'O campo senha não pode ser vazio e requer pelo menos :min caracteres'
        ];
    }
}
