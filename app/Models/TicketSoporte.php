<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class TicketSoporte extends Model
{
    protected $table = 'tickets_soporte';

    protected $fillable = [
        'numero_ticket',
        'usuario_id',
        'rol_id',
        'titulo',
        'descripcion',
        'prioridad',
        'categoria',
        'estado',
        'asignado_a',
        'respuesta_admin',
        'fecha_asignacion',
        'fecha_resolucion',
        'archivo_adjunto'
    ];

    protected $casts = [
        'fecha_asignacion' => 'datetime',
        'fecha_resolucion' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const PRIORIDADES = [
        'baja' => 'Baja',
        'media' => 'Media',
        'alta' => 'Alta'
    ];

    const CATEGORIAS = [
        'hardware' => 'Hardware',
        'software' => 'Software',
        'red' => 'Red/Conectividad',
        'acceso' => 'Control de Acceso',
        'otro' => 'Otro'
    ];

    const ESTADOS = [
        'abierto' => 'Abierto',
        'en_proceso' => 'En Proceso',
        'resuelto' => 'Resuelto',
        'cerrado' => 'Cerrado'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->numero_ticket)) {
                $ticket->numero_ticket = 'TK-' . date('Y') . '-' . str_pad(self::whereYear('created_at', date('Y'))->count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function asignadoA(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }

    public function getPrioridadTextoAttribute(): string
    {
        return self::PRIORIDADES[$this->prioridad] ?? 'Sin definir';
    }

    public function getCategoriaTextoAttribute(): string
    {
        return self::CATEGORIAS[$this->categoria] ?? 'Sin categoría';
    }

    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? 'Sin estado';
    }

    public function getPrioridadColorAttribute(): string
    {
        return match($this->prioridad) {
            'alta' => 'text-red-600 bg-red-100',
            'media' => 'text-yellow-600 bg-yellow-100',
            'baja' => 'text-green-600 bg-green-100',
            default => 'text-gray-600 bg-gray-100'
        };
    }

    public function getEstadoColorAttribute(): string
    {
        return match($this->estado) {
            'abierto' => 'text-blue-600 bg-blue-100',
            'en_proceso' => 'text-orange-600 bg-orange-100',
            'resuelto' => 'text-green-600 bg-green-100',
            'cerrado' => 'text-gray-600 bg-gray-100',
            default => 'text-gray-600 bg-gray-100'
        };
    }

    public function getTiempoTranscurridoAttribute(): string
    {
        $inicio = $this->created_at;
        $fin = $this->fecha_resolucion ?? now();

        $diff = $inicio->diff($fin);

        if ($diff->days > 0) {
            return $diff->days . ' días';
        } elseif ($diff->h > 0) {
            return $diff->h . ' horas';
        } else {
            return $diff->i . ' minutos';
        }
    }

    public function scopePorPrioridad($query, $prioridad)
    {
        return $query->where('prioridad', $prioridad);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopeAbiertos($query)
    {
        return $query->whereIn('estado', ['abierto', 'en_proceso']);
    }

    public function scopeOrdenadosPorUrgencia($query)
    {
        return $query->orderByRaw("CASE prioridad WHEN 'alta' THEN 1 WHEN 'media' THEN 2 WHEN 'baja' THEN 3 ELSE 4 END")
                     ->orderBy('created_at', 'asc');
    }

    // Relación con el rol
    public function rol()
    {
        return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'rol_id');
    }
}
