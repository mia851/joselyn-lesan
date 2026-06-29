<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReclamoRequest extends FormRequest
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
            'pedido_id' => 'required|exists:pedidos,id',
            'tipo' => 'required|in:falla_fabrica,cambio_talla,otro',
            'asunto' => 'required|string|max:150',
            'descripcion' => 'required|string|max:2000',
            // RN-05: la falla de fábrica exige evidencia
            'evidencia' => 'required_if:tipo,falla_fabrica|nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ];
    }

    public function messages(): array
    {
        return [
            'evidencia.required_if' => 'Debes adjuntar una foto o PDF como evidencia para una falla de fábrica.',
        ];
    }
}
