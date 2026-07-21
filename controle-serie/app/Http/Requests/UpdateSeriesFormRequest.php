<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateSeriesFormRequest extends FormRequest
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
        //Depois na APi posso adicionar para atualizar uma capa pra serie, fica ai pra próxima:
        return [
            'nome' => ['required', 'min:3'],
            //'seasonsQty' => ['nullable', 'integer','min:1'],
            //'episodesPerSeason' => ['nullable', 'integer', 'min:1'],
            //'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'nome.required' => 'O campo nome é obrigatório',
            'nome.min' => 'O campo nome precisa de pelo menos :min caracteres'
        ];
    }
}
