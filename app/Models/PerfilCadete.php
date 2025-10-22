<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerfilCadete extends Model
{
    use HasFactory;

    protected $table = 'perfiles_cadetes';

    protected $fillable = [
        'user_id',
        'nivel_formacion',
        'especialidad',
        'nota_promedio',
        'faltas_leves',
        'faltas_graves',
        'meritos',
        'demeritos',
        'observaciones',
    ];

    protected $casts = [
        'nota_promedio' => 'decimal:2',
        'faltas_leves' => 'integer',
        'faltas_graves' => 'integer',
        'meritos' => 'integer',
        'demeritos' => 'integer',
    ];

    /**
     * Relación con el usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con méritos y deméritos
     */
    public function meritosDemeritos(): HasMany
    {
        return $this->hasMany(MeritoDemerito::class, 'user_id', 'user_id');
    }

    /**
     * Obtener solo méritos
     */
    public function meritosObtenidos(): HasMany
    {
        return $this->meritosDemeritos()->where('tipo', 'Merito');
    }

    /**
     * Obtener solo deméritos
     */
    public function demeritosObtenidos(): HasMany
    {
        return $this->meritosDemeritos()->where('tipo', 'Demerito');
    }

    /**
     * Scopes para filtrar cadetes
     */
    public function scopePorNivel($query, $nivel)
    {
        return $query->where('nivel_formacion', $nivel);
    }

    public function scopeActivos($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('estado_usuario', 'Activo');
        });
    }

    /**
     * Calcular el puntaje total del cadete
     */
    public function getPuntajeTotalAttribute(): int
    {
        return $this->meritos - $this->demeritos;
    }

    /**
     * Obtener el estado académico del cadete
     */
    public function getEstadoAcademicoAttribute(): string
    {
        $nota = $this->nota_promedio;
        
        if ($nota >= 90) return 'Excelente';
        if ($nota >= 80) return 'Muy Bueno';
        if ($nota >= 70) return 'Bueno';
        if ($nota >= 60) return 'Regular';
        
        return 'Deficiente';
    }

    /**
     * Verificar si el cadete tiene faltas graves
     */
    public function tieneFaltasGraves(): bool
    {
        return $this->faltas_graves > 0;
    }
}