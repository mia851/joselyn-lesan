<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Cupon extends Model
{
    protected $table = 'cupones';

    protected $fillable = [
        'user_id', 'codigo', 'tipo', 'valor', 'minimo_compra',
        'usos_max', 'usos', 'vigente_hasta', 'activo',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'minimo_compra' => 'decimal:2',
        'vigente_hasta' => 'date',
        'activo' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** ¿El cupón es válido para un subtotal dado? (opcionalmente para un usuario) */
    public function esValido(float $subtotal, ?User $user = null): bool
    {
        if (! $this->activo) {
            return false;
        }
        // Cupón personal: solo lo usa su dueño
        if ($this->user_id !== null && (! $user || $user->id !== $this->user_id)) {
            return false;
        }
        if ($this->vigente_hasta && $this->vigente_hasta->isPast()) {
            return false;
        }
        if ($this->usos_max !== null && $this->usos >= $this->usos_max) {
            return false;
        }
        if ($subtotal < (float) $this->minimo_compra) {
            return false;
        }

        return true;
    }

    /** ¿Ya fue usado (cupón de un solo uso agotado)? */
    public function getUsadoAttribute(): bool
    {
        return $this->usos_max !== null && $this->usos >= $this->usos_max;
    }

    /** Crea un cupón de bienvenida del 10% para un nuevo cliente. */
    public static function crearBienvenida(User $user): self
    {
        return self::create([
            'user_id' => $user->id,
            'codigo' => 'BIENVENIDO-'.Str::upper(Str::random(6)),
            'tipo' => 'porcentaje',
            'valor' => 10,
            'minimo_compra' => 0,
            'usos_max' => 1,
            'activo' => true,
        ]);
    }

    /** Calcula el descuento que aplica este cupón sobre un subtotal. */
    public function calcularDescuento(float $subtotal): float
    {
        $desc = $this->tipo === 'porcentaje'
            ? $subtotal * ((float) $this->valor / 100)
            : (float) $this->valor;

        return round(min($desc, $subtotal), 2);
    }
}
