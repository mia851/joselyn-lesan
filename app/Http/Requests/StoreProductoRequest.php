<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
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
            'nombre' => 'required|string|max:150',
            'sku' => ['required', 'string', 'max:40', Rule::unique('productos', 'sku')->ignore($this->route('producto'))],
            'categoria_id' => 'nullable|exists:categorias,id',
            'descripcion' => 'nullable|string',
            'marca' => 'nullable|string|max:80',
            'precio' => 'required|numeric|min:0',
            'precio_oferta' => 'nullable|numeric|min:0',
            'destacado' => 'boolean',
            'activo' => 'boolean',
            'es_preventa' => 'boolean',
            'es_exclusivo' => 'boolean',
            'vip_nivel_requerido' => 'integer|between:0,3',
            'imagen' => 'nullable|image|max:2048',
            'tallas' => 'array',
            'tallas.*.talla' => 'required_with:tallas|string|max:10',
            'tallas.*.stock' => 'required_with:tallas|integer|min:0',
        ];
    }
}
