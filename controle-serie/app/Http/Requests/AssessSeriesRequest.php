<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class AssessSeriesRequest extends FormRequest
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
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000']
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'rating.required' => 'O campo rating precisa ser preenchido',
            'rating.integer' => 'O campo rating precisa ter valor válido entre 1 e 5',
            'rating.min' => 'O campo rating precisa ter no minimo min: como nota',
            'rating.max' => 'O campo rating precisa ter no máximo max: como nota',
            'comment.max' => 'O campo mensagem aceita no máximo max: caracteres'
        ];
    }
}
