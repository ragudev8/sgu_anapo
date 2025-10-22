<?php

namespace App\Livewire\Docente;

use App\Models\AsignaturaDocente;
use App\Models\Periodo;
use App\Models\Seccion;
use Livewire\Attributes\Lazy;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Docente;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
class Docentes extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $search, $docente_id, $codigo, $fecha_ingreso, $dni, $foto, $nombre, $segundo_nombre, $apellido, $segundo_apellido, $fecha_nacimiento, $residencia, $estado_civil, $direccion, $sexo, $telefono, $correo, $estado = 1, $created_at;
    
    // Campos académicos y profesionales
    public $nivel_academico, $especialidad, $grado_academico_alto, $pais_grado_academico, $grados_imparte, $experiencia_profesional, $fecha_contratacion, $tipo_contrato = 'fijo', $salario, $departamento, $facultad, $coordinador = false, $certificaciones, $anos_experiencia = 0, $experiencia_nes = 0, $numero_colegiacion, $hoja_vida;
    
    // Campos bancarios
    public $banco, $cuenta_banco, $tipo_cuenta;
    
    public $user_email, $user_password, $user_password_confirmation;
    public $showPasswordFields = false;

    public $confirmingDelete = false;
    public $IdAEliminar, $nombreAEliminar;
    public $isOpen = false;
    public $isOpenDatos = false;

    public $clasesDocente = [];
    public $clasesHistorial = [];

    public $viewMode = 'table';

    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode === 'table' ? 'cards' : 'table';
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function openDatos()
    {
        $this->isOpenDatos = true;
    }

    public function closeDatos()
    {
        $this->isOpenDatos = false;
    }

    public function historialAsignaturasDocente($idDocente)
    {
        $this->clasesDocente = AsignaturaDocente::where('docente_id', $idDocente)
            ->whereHas('periodo', function ($query) {
                $query->where('estado', true);
            })
            ->get();

        $this->clasesHistorial = AsignaturaDocente::where('docente_id', $idDocente)
            ->whereHas('periodo', function ($query) {
                $query->where('estado', false);
            })
            ->get();
    }

    public function infoDocente($idDocente)
    {
        $docente = Docente::with('user')->findOrFail($idDocente);
        $this->docente_id = $idDocente;
        $this->codigo = $docente->codigo;
        $this->dni = $docente->dni;
        $this->foto = $docente->foto;
        $this->nombre = $docente->nombre;
        $this->segundo_nombre = $docente->segundo_nombre;
        $this->apellido = $docente->apellido;
        $this->segundo_apellido = $docente->segundo_apellido;
        $this->fecha_nacimiento = $docente->fecha_nacimiento;
        $this->residencia = $docente->residencia;
        $this->estado_civil = $docente->estado_civil;
        $this->direccion = $docente->direccion;
        $this->fecha_ingreso = $docente->fecha_ingreso;
        $this->sexo = $docente->sexo;
        $this->telefono = $docente->telefono;
        $this->correo = $docente->correo;
        $this->estado = $docente->estado;
        $this->created_at = $docente->created_at;
        
        // Campos académicos y profesionales
        $this->nivel_academico = $docente->nivel_academico;
        $this->especialidad = $docente->especialidad;
        $this->grado_academico_alto = $docente->grado_academico_alto;
        $this->pais_grado_academico = $docente->pais_grado_academico;
        $this->grados_imparte = $docente->grados_imparte;
        $this->experiencia_profesional = $docente->experiencia_profesional;
        $this->fecha_contratacion = $docente->fecha_contratacion;
        $this->tipo_contrato = $docente->tipo_contrato;
        $this->salario = $docente->salario;
        $this->departamento = $docente->departamento;
        $this->facultad = $docente->facultad;
        $this->coordinador = $docente->coordinador;
        $this->certificaciones = $docente->certificaciones;
        $this->anos_experiencia = $docente->anos_experiencia;
        $this->experiencia_nes = $docente->experiencia_nes;
        $this->numero_colegiacion = $docente->numero_colegiacion;
        $this->hoja_vida = $docente->hoja_vida;
        
        // Campos bancarios
        $this->banco = $docente->banco;
        $this->cuenta_banco = $docente->cuenta_banco;
        $this->tipo_cuenta = $docente->tipo_cuenta;
        
        // Datos del usuario asociado
        if ($docente->user) {
            $this->user_email = $docente->user->email;
        } else {
            $this->user_email = '';
        }
    }

    public function mostrarDatos($idDocente)
    {
        $this->historialAsignaturasDocente($idDocente);
        $this->infoDocente($idDocente);
        $this->openDatos();
    }

    public function resetInputFields()
    {
        $this->docente_id = null;
        $this->codigo = '';
        $this->dni = '';
        $this->foto = '';
        $this->nombre = '';
        $this->segundo_nombre = '';
        $this->apellido = '';
        $this->segundo_apellido = '';
        $this->fecha_nacimiento = '';
        $this->residencia = '';
        $this->estado_civil = '';
        $this->direccion = '';
        $this->fecha_ingreso = '';
        $this->sexo = '';
        $this->telefono = '';
        $this->correo = '';
        $this->estado = 1;
        
        // Campos académicos y profesionales
        $this->nivel_academico = '';
        $this->especialidad = '';
        $this->grado_academico_alto = '';
        $this->pais_grado_academico = '';
        $this->grados_imparte = '';
        $this->experiencia_profesional = '';
        $this->fecha_contratacion = '';
        $this->tipo_contrato = 'fijo';
        $this->salario = '';
        $this->departamento = '';
        $this->facultad = '';
        $this->coordinador = false;
        $this->certificaciones = '';
        $this->anos_experiencia = 0;
        $this->experiencia_nes = 0;
        $this->numero_colegiacion = '';
        $this->hoja_vida = '';
        
        // Campos bancarios
        $this->banco = '';
        $this->cuenta_banco = '';
        $this->tipo_cuenta = '';
        
        $this->user_email = '';
        $this->user_password = '';
        $this->user_password_confirmation = '';
        $this->showPasswordFields = false;
    }

    public function toggleEstado($id)
    {
        $docente = Docente::findOrFail($id);
        $docente->estado = !$docente->estado;
        $docente->save();
        
        
        if ($docente->user) {
            $docente->user->active = $docente->estado;
            $docente->user->save();
        }
    }

    public function store()
    {
        $rules = [
            'codigo' => [
                'required',
                'string',
                'max:255',
                'unique:docentes,codigo,' . $this->docente_id,
            ],
            'dni' => [
                'required',
                'string',
                'max:255',
                'unique:docentes,dni,' . $this->docente_id,
            ],
            'foto' => 'nullable|image',
            'nombre' => 'required|string|max:255',
            'segundo_nombre' => 'nullable|string|max:255',
            'apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'fecha_ingreso' => 'nullable|date',
            'residencia' => 'required|string|max:255',
            'estado_civil' => 'nullable|in:Soltero/a,Casado/a,Divorciado/a,Viudo/a,Unión Libre',
            'direccion' => 'nullable|string',
            'sexo' => 'required|in:Masculino,Femenino',
            'telefono' => 'required|string|max:20',
            'correo' => 'required|email|max:255',
            
            // Campos académicos y profesionales
            'nivel_academico' => 'nullable|string|max:100',
            'especialidad' => 'nullable|string|max:255',
            'grado_academico_alto' => 'nullable|in:Bachiller,Licenciatura,Especialidad,Maestría,Doctorado',
            'pais_grado_academico' => 'nullable|string|max:100',
            'experiencia_profesional' => 'nullable|string',
            'fecha_contratacion' => 'nullable|date',
            'tipo_contrato' => 'required|in:fijo,temporal,por_horas',
            'salario' => 'nullable|numeric|min:0',
            'departamento' => 'nullable|string|max:100',
            'facultad' => 'nullable|string|max:100',
            'coordinador' => 'boolean',
            'certificaciones' => 'nullable|string',
            'anos_experiencia' => 'nullable|integer|min:0',
            'experiencia_nes' => 'nullable|integer|min:0',
            'numero_colegiacion' => 'nullable|string|max:50',
            'grados_imparte' => 'nullable|string',
            'hoja_vida' => 'nullable|file|mimes:pdf|max:10240',
            
            // Campos bancarios
            'banco' => 'nullable|string|max:100',
            'cuenta_banco' => 'nullable|string|max:30',
            'tipo_cuenta' => 'nullable|string|max:50',
        ];

        if (!$this->docente_id || $this->user_email != Docente::find($this->docente_id)->user->email) {
            $rules['user_email'] = 'required|email|unique:users,email,' . ($this->docente_id ? Docente::find($this->docente_id)->user_id : 'NULL');
        }

        if ($this->user_password) {
            $rules['user_password'] = 'min:8|same:user_password_confirmation';
        } elseif (!$this->docente_id) {
            $rules['user_password'] = 'required|min:8|same:user_password_confirmation';
        }

        $this->validate($rules);
        
        $fotoPath = $this->foto 
            ? $this->foto->store('docentesFotos', 'public')
            : ($this->docente_id ? Docente::find($this->docente_id)->foto : null);
            
        $hojaVidaPath = $this->hoja_vida 
            ? $this->hoja_vida->store('docentesHojasVida', 'public')
            : ($this->docente_id ? Docente::find($this->docente_id)->hoja_vida : null);

        try {
            DB::transaction(function () use ($fotoPath, $hojaVidaPath) {
                // Generar contraseña automáticamente si no se proporciona una
                $generatedPassword = $this->user_password ?: $this->generateRandomPassword();

                $docenteRole = \Spatie\Permission\Models\Role::where('name', 'Docente')->first();
                $userData = [
                    'name' => $this->nombre . ' ' . $this->apellido,
                    'email' => $this->correo, // Usar el correo del formulario como email del usuario
                    'active' => $this->estado,
                    'active_role_id' => $docenteRole ? $docenteRole->id : null,
                    'generated_password' => $generatedPassword, // Guardar contraseña en texto plano para mostrar
                    'password' => Hash::make($generatedPassword), // Guardar hash para autenticación
                ];

                if ($this->docente_id) {
                    $docente = Docente::findOrFail($this->docente_id);
                    $user = User::updateOrCreate(
                        ['id' => $docente->user_id],
                        $userData
                    );
                    if ($user && !$user->roles()->exists()) {
                        $user->assignRole('Docente');
                    }
                } else {
                    $user = User::create($userData);
                    $user->assignRole('Docente');
                }

                $docenteData = [
                    'codigo' => $this->codigo,
                    'dni' => $this->dni,
                    'foto' => $fotoPath ? str_replace('public/', 'storage/', $fotoPath) : null,
                    'nombre' => $this->nombre,
                    'segundo_nombre' => $this->segundo_nombre,
                    'apellido' => $this->apellido,
                    'segundo_apellido' => $this->segundo_apellido,
                    'fecha_nacimiento' => $this->fecha_nacimiento,
                    'residencia' => $this->residencia,
                    'estado_civil' => $this->estado_civil,
                    'direccion' => $this->direccion,
                    'fecha_ingreso' => (!empty($this->fecha_ingreso)) ? $this->fecha_ingreso : now(),
                    'sexo' => $this->sexo,
                    'telefono' => $this->telefono,
                    'correo' => $this->correo,
                    'estado' => $this->estado,
                    'user_id' => $user->id,
                    
                    // Campos académicos y profesionales
                    'nivel_academico' => $this->nivel_academico,
                    'especialidad' => $this->especialidad,
                    'grado_academico_alto' => $this->grado_academico_alto,
                    'pais_grado_academico' => $this->pais_grado_academico,
                    'grados_imparte' => $this->grados_imparte,
                    'experiencia_profesional' => $this->experiencia_profesional,
                    'fecha_contratacion' => $this->fecha_contratacion,
                    'tipo_contrato' => $this->tipo_contrato,
                    'salario' => $this->salario,
                    'departamento' => $this->departamento,
                    'facultad' => $this->facultad,
                    'coordinador' => $this->coordinador,
                    'certificaciones' => $this->certificaciones,
                    'anos_experiencia' => $this->anos_experiencia,
                    'experiencia_nes' => $this->experiencia_nes,
                    'numero_colegiacion' => $this->numero_colegiacion,
                    'hoja_vida' => $hojaVidaPath ? str_replace('public/', 'storage/', $hojaVidaPath) : null,
                    
                    // Campos bancarios
                    'banco' => $this->banco,
                    'cuenta_banco' => $this->cuenta_banco,
                    'tipo_cuenta' => $this->tipo_cuenta,
                ];

                $docente = Docente::updateOrCreate(['id' => $this->docente_id], $docenteData);

                if ($user && !$user->roles()->exists()) {
                    $user->assignRole('Docente');
                }

                $user->assignRole('Docente');
            });

            session()->flash(
                'message',
                $this->docente_id 
                    ? 'Docente actualizado correctamente!' 
                    : 'Docente creado correctamente!'
            );

            $this->closeModal();
            $this->resetInputFields();

        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar: ' . $e->getMessage());
            \Log::error('Error en Docentes@store', ['error' => $e->getMessage(), 'trace' => $e->getTrace()]);
        }
    }

    public function edit($id)
    {
        $docente = Docente::with('user')->findOrFail($id);
        $this->docente_id = $id;
        $this->codigo = $docente->codigo;
        $this->dni = $docente->dni;
        $this->foto = null;
        $this->nombre = $docente->nombre;
        $this->segundo_nombre = $docente->segundo_nombre;
        $this->apellido = $docente->apellido;
        $this->segundo_apellido = $docente->segundo_apellido;
        $this->fecha_nacimiento = $docente->fecha_nacimiento;
        $this->residencia = $docente->residencia;
        $this->estado_civil = $docente->estado_civil;
        $this->direccion = $docente->direccion;
        $this->fecha_ingreso = $docente->fecha_ingreso;
        $this->sexo = $docente->sexo;
        $this->telefono = $docente->telefono;
        $this->correo = $docente->correo;
        $this->estado = $docente->estado;
        $this->showPasswordFields = false; 
        
        // Campos académicos y profesionales
        $this->nivel_academico = $docente->nivel_academico;
        $this->especialidad = $docente->especialidad;
        $this->grado_academico_alto = $docente->grado_academico_alto;
        $this->pais_grado_academico = $docente->pais_grado_academico;
        $this->grados_imparte_clase = $docente->grados_imparte_clase ?? [];
        $this->experiencia_profesional = $docente->experiencia_profesional;
        $this->fecha_contratacion = $docente->fecha_contratacion;
        $this->tipo_contrato = $docente->tipo_contrato;
        $this->salario = $docente->salario;
        $this->departamento = $docente->departamento;
        $this->facultad = $docente->facultad;
        $this->coordinador = $docente->coordinador;
        $this->certificaciones = $docente->certificaciones;
        $this->anos_experiencia = $docente->anos_experiencia;
        $this->experiencia_nes_anos = $docente->experiencia_nes_anos;
        $this->numero_colegiacion = $docente->numero_colegiacion;
        $this->hoja_vida_pdf = null; // Reset para archivo nuevo
        
        // Campos bancarios
        $this->banco = $docente->banco;
        $this->numero_cuenta = $docente->numero_cuenta;
        $this->tipo_cuenta = $docente->tipo_cuenta;
        
        if ($docente->user) {
            $this->user_email = $docente->user->email;
        }

        $this->openModal();
    }
    public function delete()
    {
        if ($this->confirmingDelete) {
            $docente = Docente::find($this->IdAEliminar);

            if (!$docente) {
                session()->flash('error', 'Docente no encontrado.');
                $this->confirmingDelete = false;
                return;
            }

            if ($docente->user_id) {
                User::find($docente->user_id)->delete();
            }

            $docente->forceDelete();
            session()->flash('message', 'Docente eliminado correctamente!');
            $this->confirmingDelete = false;
        }
    }

    public function confirmDelete($id)
    {
        $docente = Docente::find($id);

        if (!$docente) {
            session()->flash('error', 'Docente no encontrado.');
            return;
        }
        if ($docente->asignaturas()->exists()) {
            session()->flash('error', 'No se puede eliminar al docente:  ' . $docente->nombre . ' ' . $docente->apellido . ', porque está enlazado a una o más clases actualmente.');
            return;
        }

        $this->IdAEliminar = $id;
        $this->nombreAEliminar = $docente->nombre;
        $this->confirmingDelete = true;
    }

    public function placeholder()
    {
        return view('livewire.Placeholder.loader')->layout('layouts.app');
    }

    public $perPage = 10;
    public function loadMore($suma)
    {
        $this->perPage = $suma;
    }

    private function generateRandomPassword()
    {
        // Generar contraseña de 8 caracteres: 4 letras + 4 números
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';

        $password = '';
        for ($i = 0; $i < 4; $i++) {
            $password .= $letters[rand(0, strlen($letters) - 1)];
        }
        for ($i = 0; $i < 4; $i++) {
            $password .= $numbers[rand(0, strlen($numbers) - 1)];
        }

        return str_shuffle($password); // Mezclar caracteres
    }

    public function render()
    {
        $docentes = Docente::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('apellido', 'like', '%' . $this->search . '%')
            ->orWhere('dni', 'like', '%' . $this->search . '%')
            ->orWhere('codigo', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate($this->perPage);

        $docentesCount = Docente::count();
        return view('livewire.docente.docentes', [
            'docentes' => $docentes,
            'docentesCount' => $docentesCount,
        ])->layout('layouts.app');
    }
}