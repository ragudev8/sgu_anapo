<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NuevoRegistro extends Model
{
    protected $table = 'nuevoregistroentrada';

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
     * Accessor para obtener el tipo de registro
     * Como esta tabla es para registros de misiones, puede ser entrada o salida
     */
    public function getTipoRegistroAttribute()
    {
        return 'mision'; // Registros de misión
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

    public function scopePorEstado($query, $estado)
    {
        return $query->where('IdEstado', $estado);
    }
}