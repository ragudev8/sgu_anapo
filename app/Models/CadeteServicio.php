<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CadeteServicio extends Model
{
    protected $table = 'cadetes_servicio';

    protected $fillable = [
        'id_cadete',
        'nombre_cadete',
        'fecha_servicio',
        'hora_inicio',
        'hora_fin',
        'estado',
        'observaciones',
        'asignado_por'
    ];

    protected $casts = [
        'fecha_servicio' => 'date',
        'hora_inicio' => 'datetime',
        'hora_fin' => 'datetime',
    ];

    /**
     * Relación con el usuario que asignó el servicio
     */
    public function asignadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }

    /**
     * Obtener el cadete de servicio activo para una fecha específica
     */
    public static function getServicioActivo($fecha = null)
    {
        $fecha = $fecha ?? now()->toDateString();

        return static::where('fecha_servicio', $fecha)
            ->where('estado', 'activo')
            ->first();
    }

    /**
     * Verificar si hay un cadete de servicio activo
     */
    public static function hayServicioActivo($fecha = null)
    {
        return static::getServicioActivo($fecha) !== null;
    }

    /**
     * Finalizar el servicio actual
     */
    public function finalizarServicio()
    {
        $this->update([
            'hora_fin' => now(),
            'estado' => 'finalizado'
        ]);
    }
}
