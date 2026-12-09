<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $productoId = $this->route('producto')?->id ?? $this->route('producto');

        return [
            'nombre' => 'sometimes|required|string|max:120',
            'sku' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('productos', 'sku')->ignore($productoId),
            ],
            'precio_cop' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'activo' => 'sometimes|boolean',
        ];
    }
}
