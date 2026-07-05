<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'price' => 'required | numeric | min:0',
            'description' => 'required | min:10',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Il prodotto deve avere un nome.',
            'price.required' => 'Il prodotto deve avere un prezzo. Il prezzo deve essere un numero maggiore di 0.',
            'price.numeric' => 'Il prezzo deve essere un numero.',
            'price.min' => 'Il prezzo deve essere maggiore di 0.',
            'description.required' => 'Il prodotto deve avere una descrizione di almeno 10 caratteri.',
            'description.min' => ' La descrizione deve avere almeno 10 caratteri.',
        ];
    }

}
