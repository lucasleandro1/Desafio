<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $itemId = $this->route('item');

        return [
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000'
            ],
            'price' => [
                'sometimes',
                'required',
                'numeric',
                'min:0.01',
                'max:999999.99'
            ],
            'quantity' => [
                'sometimes',
                'required',
                'integer',
                'min:0',
                'max:999999'
            ],
            'code' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
                Rule::unique('items', 'code')->ignore($itemId)
            ],
            'department_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:departments,id'
            ]
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do item é obrigatório.',
            'name.string' => 'O nome deve ser um texto válido.',
            'name.max' => 'O nome não pode ter mais de 255 caracteres.',
            'description.string' => 'A descrição deve ser um texto válido.',
            'description.max' => 'A descrição não pode ter mais de 1000 caracteres.',
            'price.required' => 'O preço é obrigatório.',
            'price.numeric' => 'O preço deve ser um número válido.',
            'price.min' => 'O preço deve ser maior que zero.',
            'price.max' => 'O preço não pode ser maior que R$ 999.999,99.',
            'quantity.required' => 'A quantidade é obrigatória.',
            'quantity.integer' => 'A quantidade deve ser um número inteiro.',
            'quantity.min' => 'A quantidade não pode ser negativa.',
            'quantity.max' => 'A quantidade não pode ser maior que 999.999.',
            'code.string' => 'O código deve ser um texto válido.',
            'code.max' => 'O código não pode ter mais de 50 caracteres.',
            'code.unique' => 'Já existe um item com este código.',
            'department_id.required' => 'O departamento é obrigatório.',
            'department_id.integer' => 'ID do departamento deve ser um número inteiro.',
            'department_id.exists' => 'O departamento selecionado não existe.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'description' => 'descrição',
            'price' => 'preço',
            'quantity' => 'quantidade',
            'code' => 'código',
            'department_id' => 'departamento'
        ];
    }
}
