<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';
    
    protected $primaryKey = 'Placa';
    
    public $incrementing = false;
    
    protected $keyType = 'string';
    
    public function getRouteKeyName()
    {
        return 'Placa';
    }

    protected $fillable = [
        'Placa',
        'Marca',
        'Modelo',
        'Tipo',
        'Anio',
        'Color',
        'Motor',
        'NumeroChasis',
        'Registro',
        'Equipo',
        'Kilometro',
        'Responsable',
        'identidad',
        'nombre_completo',
        'grado',
        'celular',
        'foto_perfil',
        'foto_vehiculo',
        'Observacion',
        'IdEstadoVehiculo',
        'consumo_promedio',
        'fecha_ultimo_mantenimiento',
        'fecha_proximo_mantenimiento',
        'numero_seguro',
        'vencimiento_seguro',
        'numero_tarjeta_circulacion',
        'vencimiento_tarjeta',
    ];

    protected $casts = [
        'Anio' => 'integer',
        'Kilometro' => 'integer',
        'consumo_promedio' => 'decimal:2',
        'fecha_ultimo_mantenimiento' => 'date',
        'fecha_proximo_mantenimiento' => 'date',
        'vencimiento_seguro' => 'date',
        'vencimiento_tarjeta' => 'date',
    ];

    /**
     * Scopes para filtros comunes
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('Tipo', $tipo);
    }

    public function scopePorMarca($query, $marca)
    {
        return $query->where('Marca', $marca);
    }

    public function scopeConResponsable($query)
    {
        return $query->whereNotNull('Responsable');
    }

    public function scopeActivos($query)
    {
        return $query->where('IdEstadoVehiculo', 1);
    }

    public function scopeOperativos($query)
    {
        return $query->where('IdEstadoVehiculo', 1);
    }

    /**
     * Relación con el estado del vehículo
     */
    public function estadoVehiculo(): BelongsTo
    {
        return $this->belongsTo(EstadoVehiculo::class, 'IdEstadoVehiculo', 'IdEstadoVehiculo');
    }

    /**
     * Relación con los registros de misiones
     */
    public function registros(): HasMany
    {
        return $this->hasMany(RegistroVehiculo::class, 'placa', 'Placa');
    }

    /**
     * Verificar si el vehículo está en misión
     */
    public function estaEnMision()
    {
        return RegistroVehiculo::vehiculoEnMision($this->Placa);
    }

    /**
     * Obtener el último registro
     */
    public function ultimoRegistro()
    {
        return $this->registros()->latest('hora_fecha')->first();
    }
}