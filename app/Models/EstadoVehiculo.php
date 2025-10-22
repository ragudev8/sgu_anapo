<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoVehiculo extends Model
{
    use HasFactory;

    protected $table = 'estados_vehiculo';
    protected $primaryKey = 'IdEstadoVehiculo';

    protected $fillable = [
        'Estado',
        'Descripcion',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];

    /**
     * Relación con vehículos
     */
    public function vehiculos(): HasMany
    {
        return $this->hasMany(Vehiculo::class, 'IdEstadoVehiculo', 'IdEstadoVehiculo');
    }

    /**
     * Scope para estados activos
     */
    public function scopeActivos($query)
    {
        return $query->where('Activo', true);
    }

    /**
     * Scope para estado operativo
     */
    public function scopeOperativo($query)
    {
        return $query->where('Estado', 'Operativo');
    }
}
