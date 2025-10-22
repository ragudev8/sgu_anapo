<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeritoDemerito extends Model
{
    use HasFactory;

    protected $table = 'meritos_demeritos';

    protected $fillable = [
        'user_id',
        'otorgado_por',
        'tipo',
        'titulo',
        'descripcion',
        'fecha',
        'puntos',
        'categoria',
        'gravedad',
        'observaciones',
        'activo',
    ];

    protected $casts = [
        'fecha' => 'date',
        'puntos' => 'integer',
        'activo' => 'boolean',
    ];

    /**
     * Relación con el usuario que recibe el mérito/demérito
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación con el usuario que otorgó el mérito/demérito
     */
    public function otorgadoPorUsuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'otorgado_por');
    }

    /**
     * Scopes para filtros
     */
    public function scopeMeritos($query)
    {
        return $query->where('tipo', 'Merito');
    }

    public function scopeDemeritos($query)
    {
        return $query->where('tipo', 'Demerito');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorGravedad($query, $gravedad)
    {
        return $query->where('gravedad', $gravedad);
    }

    /**
     * Verificar si es un mérito
     */
    public function isMerito(): bool
    {
        return $this->tipo === 'Merito';
    }

    /**
     * Verificar si es un demérito
     */
    public function isDemerito(): bool
    {
        return $this->tipo === 'Demerito';
    }

    /**
     * Obtener el color según el tipo
     */
    public function getColorAttribute(): string
    {
        return $this->isMerito() ? 'success' : 'danger';
    }

    /**
     * Obtener icono según el tipo
     */
    public function getIconoAttribute(): string
    {
        return $this->isMerito() ? 'fas fa-star' : 'fas fa-exclamation-triangle';
    }
}
