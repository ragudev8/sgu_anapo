<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'generated_password',
        'active',
        'active_role_id',
        'identidad',
        'sexo',
        'anio_policial',
        'rango_policial',
        'fecha_ingreso',
        'fecha_nacimiento',
        'telefono',
        'direccion',
        'contacto_emergencia',
        'telefono_emergencia',
        'estado_usuario',
    ];

   
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'fecha_ingreso' => 'date',
            'fecha_nacimiento' => 'date',
        ];
    }
    public function docente()
    {
        return $this->hasOne(Docente::class);
    }
    public function asignaturaEstudiante()
    {
        return $this->hasOne(\App\Models\AsignaturaEstudiante::class, 'estudiantes_id', 'id');
    }

    public function estudiante()
    {
        return $this->hasOne(\App\Models\Estudiante::class, 'user_id', 'id');
    }

    public function getActiveRoleAttribute()
    {
        return \Spatie\Permission\Models\Role::find($this->active_role_id);
    }

    /**
     * Relación con perfil de cadete
     */
    public function perfilCadete()
    {
        return $this->hasOne(PerfilCadete::class);
    }

    /**
     * Relación con méritos y deméritos
     */
    public function meritosDemeritos()
    {
        return $this->hasMany(MeritoDemerito::class);
    }

    /**
     * Relación con registros de vehículos
     */
    public function registrosVehiculo()
    {
        return $this->hasMany(RegistroVehiculo::class, 'IdUsuario');
    }

    /**
     * Verificar si el usuario es cadete
     */
    public function isCadete(): bool
    {
        return $this->hasRole('Cadete') || $this->perfilCadete !== null;
    }

    /**
     * Verificar si el usuario es oficial
     */
    public function isOficial(): bool
    {
        return $this->hasRole('Oficial') || $this->rango_policial !== null;
    }

    /**
     * Obtener nombre completo con rango
     */
    public function getNombreCompletoAttribute(): string
    {
        return $this->rango_policial 
            ? "{$this->rango_policial} {$this->name}"
            : $this->name;
    }

    /**
     * Verificar si el usuario está activo
     */
    public function isActive(): bool
    {
        return $this->estado_usuario === 'Activo';
    }
}