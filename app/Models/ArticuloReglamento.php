<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticuloReglamento extends Model
{
    use HasFactory;

    protected $table = 'articulos_reglamento';

    protected $fillable = [
        'reglamento_id',
        'numero_articulo',
        'titulo',
        'contenido',
        'orden',
    ];

    protected $casts = [
        'orden' => 'integer',
    ];

    /**
     * Relación con reglamento
     */
    public function reglamento(): BelongsTo
    {
        return $this->belongsTo(Reglamento::class);
    }

    /**
     * Scope ordenado por orden
     */
    public function scopeOrdenado($query)
    {
        return $query->orderBy('orden', 'asc');
    }
}
