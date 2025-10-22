<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroVehiculo extends Model
{
    protected $table = 'registros_vehiculo';

    protected $primaryKey = 'IdRegistro';

    protected $fillable = [
        'Placa',
        'IdUsuario',
        'FechaSalida',
        'HoraSalida',
        'FechaEntrada',
        'HoraEntrada',
        'KilometrajeInicial',
        'KilometrajeFinal',
        'Destino',
        'Motivo',
        'Observaciones',
        'CombustibleInicial',
        'CombustibleFinal',
        'EstadoVehiculo',
        'Completado'
    ];

    protected $casts = [
        'FechaSalida' => 'date',
        'FechaEntrada' => 'date',
        'HoraSalida' => 'datetime',
        'HoraEntrada' => 'datetime',
        'KilometrajeInicial' => 'integer',
        'KilometrajeFinal' => 'integer',
        'CombustibleInicial' => 'decimal:2',
        'CombustibleFinal' => 'decimal:2',
        'Completado' => 'boolean',
    ];

    /**
     * Relación con el vehículo
     */
    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class, 'Placa', 'Placa');
    }

    /**
     * Relación con el usuario que registró
     */
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'IdUsuario');
    }

    /**
     * Scopes para filtros comunes
     */
    public function scopeEntradas($query)
    {
        return $query->whereNotNull('FechaEntrada');
    }

    public function scopeSalidas($query)
    {
        return $query->whereNotNull('FechaSalida');
    }

    public function scopePorVehiculo($query, $placa)
    {
        return $query->where('Placa', $placa);
    }

    public function scopeEntreFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('FechaSalida', [$fechaInicio, $fechaFin]);
    }

    /**
     * Obtener el último registro de un vehículo
     */
    public static function ultimoRegistroPorVehiculo($placa)
    {
        return static::where('Placa', $placa)
            ->orderBy('FechaSalida', 'desc')
            ->orderBy('HoraSalida', 'desc')
            ->first();
    }

    /**
     * Verificar si un vehículo está en misión (salió pero no ha regresado)
     */
    public static function vehiculoEnMision($placa)
    {
        $ultimoRegistro = static::ultimoRegistroPorVehiculo($placa);

        return $ultimoRegistro && $ultimoRegistro->FechaSalida && !$ultimoRegistro->FechaEntrada;
    }

    /**
     * Accessor para obtener la fecha y hora como un campo unificado
     */
    public function getHoraFechaAttribute()
    {
        return $this->HoraSalida ?? $this->FechaSalida;
    }

    /**
     * Accessor para obtener el tipo de registro
     */
    public function getTipoRegistroAttribute()
    {
        if ($this->FechaEntrada) {
            return 'entrada';
        } elseif ($this->FechaSalida) {
            return 'salida';
        }
        return 'pendiente';
    }

    /**
     * Accessors para compatibilidad con vistas
     */
    public function getPlacaAttribute($value)
    {
        return $this->attributes['Placa'];
    }

    public function getIdCadeteAttribute()
    {
        return $this->IdUsuario;
    }

    public function getConductorAttribute()
    {
        return $this->Destino; // Usando Destino como conductor temporalmente
    }

    public function getKilometrajeNuevoAttribute()
    {
        return $this->KilometrajeFinal ?? $this->KilometrajeInicial;
    }

    public function getObservacionAttribute()
    {
        return $this->Observaciones;
    }
}
