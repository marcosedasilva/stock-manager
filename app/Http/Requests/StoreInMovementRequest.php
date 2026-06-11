<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_option' => 'required|in:existing,new',
            'item_id' => 'required_if:item_option,existing|nullable|exists:items,id',
            
            'name' => 'required_if:item_option,new|nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            
            'unit' => 'required_if:item_option,new|nullable|string|max:100',
            
            'location' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|gt:0',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required_if' => 'Você precisa selecionar um item cadastrado.',
            'name.required_if' => 'O nome do item é obrigatório para um novo cadastro.',
            'unit.required_if' => 'Selecione uma unidade de medida válida para o novo item.',
            'quantity.gt' => 'A quantidade deve ser maior que zero.',
        ];
    }
}