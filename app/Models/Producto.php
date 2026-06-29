<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id', 'nombre', 'slug', 'sku', 'descripcion', 'marca',
        'precio', 'precio_oferta', 'imagen', 'destacado', 'activo',
        'es_preventa', 'es_exclusivo', 'vip_nivel_requerido',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'precio_oferta' => 'decimal:2',
        'destacado' => 'boolean',
        'activo' => 'boolean',
        'es_preventa' => 'boolean',
        'es_exclusivo' => 'boolean',
        'vip_nivel_requerido' => 'integer',
    ];

    protected $appends = ['precio_final', 'stock_total'];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function tallas(): HasMany
    {
        return $this->hasMany(ProductoTalla::class);
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(ProductoImagen::class)->orderBy('orden');
    }

    /** Precio vigente: el de oferta si existe, si no el normal. */
    public function getPrecioFinalAttribute()
    {
        return $this->precio_oferta && $this->precio_oferta > 0
            ? $this->precio_oferta
            : $this->precio;
    }

    public function getStockTotalAttribute(): int
    {
        return (int) ($this->tallas->sum('stock') ?? 0);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Nivel VIP del usuario (0 si es invitado). El admin ve todo. */
    public static function nivelDe(?User $user): int
    {
        if ($user && $user->es_admin) {
            return 99;
        }

        return $user?->vip_level ?? 0;
    }

    /** Filtra los productos que un nivel VIP puede ver/comprar. */
    public function scopeAccesiblePara($query, ?User $user)
    {
        return $query->where('vip_nivel_requerido', '<=', self::nivelDe($user));
    }

    /** ¿Este usuario puede acceder a este producto según su nivel VIP? */
    public function accesiblePor(?User $user): bool
    {
        return $this->vip_nivel_requerido <= self::nivelDe($user);
    }
}
