<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

class StoreOutMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => 'required|exists:items,id',
            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                function ($attribute, $value, $fail) {
                    $item = Item::find($this->item_id);
                    if ($item && $item->current_quantity < $value) {
                        $fail("Quantidade indisponível. Estoque atual deste item: {$item->current_quantity} {$item->unit->label()}.");
                    }
                }
            ],
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required' => 'Selecione um item para dar saída.',
            'quantity.gt' => 'A quantidade de saída deve ser maior que zero.',
        ];
    }
}