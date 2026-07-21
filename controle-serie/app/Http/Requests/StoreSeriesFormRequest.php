<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreSeriesFormRequest extends FormRequest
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
            'nome' => ['required', 'min:3'],
            'seasonsQty' => ['required', 'integer','min:1'],
            'episodesPerSeason' => ['required', 'integer', 'min:1'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'nome.required' => 'O campo nome é obrigatório',
            'nome.min' => 'O campo nome precisa de pelo menos :min caracteres',
            'seasonsQty.required' => 'O campo temporadas não pode ser vazio',
            'episodesPerSeason' => 'O campo episodio não pode ser vazio',
            'cover.mimes' => 'O arquivo tem que ser em formato válido: jpeg, jpg, png',
        ];
    }
}
