<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $fillable = [
        'numero', 'user_id', 'nombre_cliente', 'email_cliente', 'telefono',
        'tipo_entrega', 'direccion_envio', 'ciudad', 'referencia',
        'subtotal', 'descuento', 'cupon_codigo', 'envio', 'total',
        'estado', 'metodo_pago', 'culqi_charge_id', 'comprobante', 'numero_operacion',
        'courier', 'numero_seguimiento', 'notas',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'envio' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /** ¿El cliente todavía puede cancelar este pedido? */
    public function puedeCancelarse(): bool
    {
        return in_array($this->estado, ['pendiente_pago', 'pagado', 'preparando']);
    }

    /** ¿Este pedido necesita que el cliente suba su comprobante de pago? */
    public function requiereComprobante(): bool
    {
        return $this->estado === 'pendiente_pago'
            && in_array($this->metodo_pago, ['yape', 'plin', 'transferencia']);
    }

    public function reclamos(): HasMany
    {
        return $this->hasMany(Reclamo::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'numero';
    }
}
