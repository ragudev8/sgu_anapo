<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reglamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'titulo',
        'codigo',
        'resumen',
        'contenido',
        'archivo_pdf',
        'fecha_publicacion',
        'fecha_vigencia',
        'version',
        'estado',
        'tags',
        'visualizaciones',
        'destacado',
    ];

    protected $casts = [
        'fecha_publicacion' => 'date',
        'fecha_vigencia' => 'date',
        'visualizaciones' => 'integer',
        'destacado' => 'boolean',
    ];

    /**
     * Relación con categoría
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaReglamento::class, 'categoria_id');
    }

    /**
     * Relación con artículos
     */
    public function articulos(): HasMany
    {
        return $this->hasMany(ArticuloReglamento::class);
    }

    /**
     * Scopes
     */
    public function scopePublicado($query)
    {
        return $query->where('estado', 'Publicado');
    }

    public function scopeDestacado($query)
    {
        return $query->where('destacado', true);
    }

    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('titulo', 'LIKE', "%{$termino}%")
              ->orWhere('codigo', 'LIKE', "%{$termino}%")
              ->orWhere('tags', 'LIKE', "%{$termino}%")
              ->orWhere('contenido', 'LIKE', "%{$termino}%");
        });
    }

    /**
     * Accessor para tags como array
     */
    public function getTagsArrayAttribute()
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }

    /**
     * Verificar si tiene PDF
     */
    public function tienePdf(): bool
    {
        return !empty($this->archivo_pdf);
    }

    /**
     * URL del PDF
     */
    public function getUrlPdfAttribute(): ?string
    {
        return $this->tienePdf() ? route('reglamento.pdf', $this) : null;
    }
}
