<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            'nombre_cliente' => 'required|string|max:150',
            'email_cliente' => 'required|email|max:150',
            'telefono' => 'required|string|max:20',
            'tipo_entrega' => 'required|in:envio,recojo',
            'direccion_envio' => 'required_if:tipo_entrega,envio|nullable|string|max:255',
            'ciudad' => 'required_if:tipo_entrega,envio|nullable|string|max:100',
            'referencia' => 'nullable|string|max:255',
            'metodo_pago' => 'required|in:tarjeta,yape,plin,transferencia,contraentrega,paypal,mercadopago',
            'culqi_token' => 'nullable|required_if:metodo_pago,tarjeta|string',
            'paypal_order_id' => 'nullable|required_if:metodo_pago,paypal|string',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre_cliente' => 'nombre',
            'email_cliente' => 'correo',
            'direccion_envio' => 'dirección',
            'culqi_token' => 'pago',
        ];
    }
}
