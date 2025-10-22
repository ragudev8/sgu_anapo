<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NuevoRegistroEntrada extends Model
{
    protected $table = 'nuevoregistro';

    protected $primaryKey = 'IdReporte';

    public $timestamps = false;

    protected $fillable = [
        'Nuevo_Kilometraje',
        'HoraFecha',
        'observacion',
        'Placa',
        'IdCadete',
        'IdDepartamento',
        'IdEstado',
        'Conductor'
    ];

    protected $casts = [
        'HoraFecha' => 'datetime',
        'Nuevo_Kilometraje' => 'integer',
        'IdDepartamento' => 'integer',
        'IdEstado' => 'integer',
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
        return $this->belongsTo(User::class, 'IdCadete', 'id');
    }

    /**
     * Relación con el departamento
     */
    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'IdDepartamento', 'id');
    }

    /**
     * Relación con el estado
     */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoVehiculo::class, 'IdEstado', 'IdEstadoVehiculo');
    }

    /**
     * Accessor para obtener la fecha y hora como un campo unificado
     */
    public function getHoraFechaAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value) : null;
    }

    /**
     * Accessor para obtener el tipo de registro basado en el contexto
     * Como esta tabla parece ser solo de entradas, siempre retorna 'entrada'
     */
    public function getTipoRegistroAttribute()
    {
        return 'entrada';
    }

    /**
     * Accessor para compatibilidad con la vista anterior
     */
    public function getIdCadeteAttribute($value)
    {
        return $value;
    }

    /**
     * Accessor para compatibilidad con la vista anterior
     */
    public function getPlacaAttribute($value)
    {
        return $value;
    }

    /**
     * Accessor para compatibilidad con la vista anterior
     */
    public function getKilometrajeNuevoAttribute()
    {
        return $this->Nuevo_Kilometraje;
    }

    /**
     * Accessor para compatibilidad con la vista anterior
     */
    public function getObservacionAttribute($value)
    {
        return $value;
    }

    /**
     * Scopes para filtros comunes
     */
    public function scopePorVehiculo($query, $placa)
    {
        return $query->where('Placa', $placa);
    }

    public function scopeEntreFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('HoraFecha', [$fechaInicio, $fechaFin]);
    }

    public function scopePorCadete($query, $cadete)
    {
        return $query->where('IdCadete', 'like', '%' . $cadete . '%');
    }
}