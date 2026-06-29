<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reclamo extends Model
{
    protected $fillable = [
        'numero', 'user_id', 'pedido_id', 'tipo', 'asunto',
        'descripcion', 'evidencia', 'estado', 'respuesta',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function getRouteKeyName(): string
    {
        return 'numero';
    }
}
