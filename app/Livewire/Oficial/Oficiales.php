<?php

namespace App\Livewire\Oficial;

use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Oficial;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Oficiales extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $search, $oficial_id, $codigo, $fecha_ingreso, $dni, $foto, $nombre, $segundo_nombre, $apellido, $segundo_apellido, $fecha_nacimiento, $residencia, $estado_civil, $direccion, $sexo, $telefono, $correo, $estado = 1, $created_at;
    
    // Campos académicos y profesionales
    public $nivel_academico, $especialidad, $grado_academico_alto, $pais_grado_academico, $grados_imparte, $experiencia_profesional, $fecha_contratacion, $tipo_contrato = 'fijo', $salario, $departamento, $facultad, $coordinador = false, $certificaciones, $anos_experiencia = 0, $experiencia_nes = 0, $numero_colegiacion, $hoja_vida;
    
    // Campos bancarios
    public $banco, $cuenta_banco, $tipo_cuenta;
    
    // Campos específicos para oficiales
    public $rango, $unidad_asignada, $fecha_promocion, $especialidad_policial, $condecoraciones, $estado_servicio = 'Activo';
    
    public $user_email, $user_password, $user_password_confirmation;

    public $confirmingDelete = false;
    public $IdAEliminar, $nombreAEliminar;
    public $isOpen = false;
    public $isOpenDatos = false;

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

    public function infoOficial($idOficial)
    {
        $oficial = Oficial::with('user')->findOrFail($idOficial);
        $this->oficial_id = $idOficial;
        $this->codigo = $oficial->codigo;
        $this->dni = $oficial->dni;
        $this->foto = $oficial->foto;
        $this->nombre = $oficial->nombre;
        $this->segundo_nombre = $oficial->segundo_nombre;
        $this->apellido = $oficial->apellido;
        $this->segundo_apellido = $oficial->segundo_apellido;
        $this->fecha_nacimiento = $oficial->fecha_nacimiento;
        $this->residencia = $oficial->residencia;
        $this->estado_civil = $oficial->estado_civil;
        $this->direccion = $oficial->direccion;
        $this->fecha_ingreso = $oficial->fecha_ingreso;
        $this->sexo = $oficial->sexo;
        $this->telefono = $oficial->telefono;
        $this->correo = $oficial->correo;
        $this->estado = $oficial->estado;
        $this->created_at = $oficial->created_at;
        
        // Campos académicos y profesionales
        $this->nivel_academico = $oficial->nivel_academico;
        $this->especialidad = $oficial->especialidad;
        $this->grado_academico_alto = $oficial->grado_academico_alto;
        $this->pais_grado_academico = $oficial->pais_grado_academico;
        $this->grados_imparte_clase = $oficial->grados_imparte_clase ?? [];
        $this->experiencia_profesional = $oficial->experiencia_profesional;
        $this->fecha_contratacion = $oficial->fecha_contratacion;
        $this->tipo_contrato = $oficial->tipo_contrato;
        $this->salario = $oficial->salario;
        $this->departamento = $oficial->departamento;
        $this->facultad = $oficial->facultad;
        $this->coordinador = $oficial->coordinador;
        $this->certificaciones = $oficial->certificaciones;
        $this->anos_experiencia = $oficial->anos_experiencia;
        $this->experiencia_nes_anos = $oficial->experiencia_nes_anos;
        $this->numero_colegiacion = $oficial->numero_colegiacion;
        $this->hoja_vida_pdf = $oficial->hoja_vida_pdf;
        
        // Campos bancarios
        $this->banco = $oficial->banco;
        $this->numero_cuenta = $oficial->numero_cuenta;
        $this->tipo_cuenta = $oficial->tipo_cuenta;
        
        // Campos específicos para oficiales
        $this->rango = $oficial->rango;
        $this->unidad_asignada = $oficial->unidad_asignada;
        $this->fecha_promocion = $oficial->fecha_promocion;
        $this->especialidad_policial = $oficial->especialidad_policial;
        $this->condecoraciones = $oficial->condecoraciones;
        $this->estado_servicio = $oficial->estado_servicio;
        
        // Datos del usuario asociado
        if ($oficial->user) {
            $this->user_email = $oficial->user->email;
        } else {
            $this->user_email = '';
        }
    }

    public function mostrarDatos($idOficial)
    {
        $this->infoOficial($idOficial);
        $this->openDatos();
    }

    public function resetInputFields()
    {
        $this->oficial_id = null;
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
        $this->grados_imparte_clase = [];
        $this->experiencia_profesional = '';
        $this->fecha_contratacion = '';
        $this->tipo_contrato = 'fijo';
        $this->salario = '';
        $this->departamento = '';
        $this->facultad = '';
        $this->coordinador = false;
        $this->certificaciones = '';
        $this->anos_experiencia = 0;
        $this->experiencia_nes_anos = 0;
        $this->numero_colegiacion = '';
        $this->hoja_vida_pdf = '';
        
        // Campos bancarios
        $this->banco = '';
        $this->numero_cuenta = '';
        $this->tipo_cuenta = '';
        
        // Campos específicos para oficiales
        $this->rango = '';
        $this->unidad_asignada = '';
        $this->fecha_promocion = '';
        $this->especialidad_policial = '';
        $this->condecoraciones = '';
        $this->estado_servicio = 'Activo';
        
        $this->user_email = '';
        $this->user_password = '';
        $this->user_password_confirmation = '';
    }

    public function toggleEstado($id)
    {
        $oficial = Oficial::findOrFail($id);
        $oficial->estado = !$oficial->estado;
        $oficial->save();
        
        if ($oficial->user) {
            $oficial->user->active = $oficial->estado;
            $oficial->user->save();
        }
    }

    public function store()
    {
        $rules = [
            'codigo' => [
                'required',
                'string',
                'max:255',
                'unique:oficiales,codigo,' . $this->oficial_id,
            ],
            'dni' => [
                'required',
                'string',
                'max:255',
                'unique:oficiales,dni,' . $this->oficial_id,
            ],
            'foto' => 'nullable|image',
            'nombre' => 'required|string|max:255',
            'segundo_nombre' => 'nullable|string|max:255',
            'apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'fecha_ingreso' => 'nullable|date',
            'residencia' => 'required|string|max:255',
            'estado_civil' => 'nullable|in:Soltero,Casado,Divorciado,Viudo,Unión Libre',
            'direccion' => 'nullable|string',
            'sexo' => 'required|in:M,F',
            'telefono' => 'required|string|max:20',
            'correo' => 'required|email|max:255',
            
            // Campos académicos y profesionales
            'nivel_academico' => 'nullable|string|max:100',
            'especialidad' => 'nullable|string|max:255',
            'grado_academico_alto' => 'nullable|string|max:100',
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
            'experiencia_nes_anos' => 'nullable|integer|min:0',
            'numero_colegiacion' => 'nullable|string|max:50',
            'hoja_vida_pdf' => 'nullable|file|mimes:pdf|max:2048',
            
            // Campos bancarios
            'banco' => 'nullable|string|max:100',
            'numero_cuenta' => 'nullable|string|max:30',
            'tipo_cuenta' => 'nullable|string|max:50',
            
            // Campos específicos para oficiales
            'rango' => 'nullable|string|max:50',
            'unidad_asignada' => 'nullable|string|max:100',
            'fecha_promocion' => 'nullable|date',
            'especialidad_policial' => 'nullable|string|max:100',
            'condecoraciones' => 'nullable|string',
            'estado_servicio' => 'required|in:Activo,Licencia,Suspendido,Retirado',
        ];

        if (!$this->oficial_id || $this->user_email != Oficial::find($this->oficial_id)->user->email) {
            $rules['user_email'] = 'required|email|unique:users,email,' . ($this->oficial_id ? Oficial::find($this->oficial_id)->user_id : 'NULL');
        }

        if ($this->user_password) {
            $rules['user_password'] = 'min:8|same:user_password_confirmation';
        } elseif (!$this->oficial_id) {
            $rules['user_password'] = 'required|min:8|same:user_password_confirmation';
        }

        $this->validate($rules);
        
        $fotoPath = $this->foto 
            ? $this->foto->store('oficialesFotos', 'public')
            : ($this->oficial_id ? Oficial::find($this->oficial_id)->foto : null);
            
        $hojaVidaPath = $this->hoja_vida_pdf 
            ? $this->hoja_vida_pdf->store('oficialesHojasVida', 'public')
            : ($this->oficial_id ? Oficial::find($this->oficial_id)->hoja_vida_pdf : null);

        try {
            DB::transaction(function () use ($fotoPath, $hojaVidaPath) {
                // Generar contraseña automáticamente si no se proporciona una
                $generatedPassword = $this->user_password ?: $this->generateRandomPassword();

                $oficialRole = \Spatie\Permission\Models\Role::where('name', 'Oficial')->first();
                $userData = [
                    'name' => $this->nombre . ' ' . $this->apellido,
                    'email' => $this->correo, // Usar el correo del formulario como email del usuario
                    'active' => $this->estado,
                    'active_role_id' => $oficialRole ? $oficialRole->id : null,
                    'generated_password' => $generatedPassword, // Guardar contraseña en texto plano para mostrar
                    'password' => Hash::make($generatedPassword), // Guardar hash para autenticación
                ];

                if ($this->oficial_id) {
                    $oficial = Oficial::findOrFail($this->oficial_id);
                    $user = User::updateOrCreate(
                        ['id' => $oficial->user_id],
                        $userData
                    );
                    if ($user && !$user->roles()->exists()) {
                        $user->assignRole('Oficial');
                    }
                } else {
                    $user = User::create($userData);
                    $user->assignRole('Oficial');
                }

                $oficialData = [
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
                    'grados_imparte_clase' => $this->grados_imparte_clase,
                    'experiencia_profesional' => $this->experiencia_profesional,
                    'fecha_contratacion' => $this->fecha_contratacion,
                    'tipo_contrato' => $this->tipo_contrato,
                    'salario' => $this->salario,
                    'departamento' => $this->departamento,
                    'facultad' => $this->facultad,
                    'coordinador' => $this->coordinador,
                    'certificaciones' => $this->certificaciones,
                    'anos_experiencia' => $this->anos_experiencia,
                    'experiencia_nes_anos' => $this->experiencia_nes_anos,
                    'numero_colegiacion' => $this->numero_colegiacion,
                    'hoja_vida_pdf' => $hojaVidaPath ? str_replace('public/', 'storage/', $hojaVidaPath) : null,
                    
                    // Campos bancarios
                    'banco' => $this->banco,
                    'numero_cuenta' => $this->numero_cuenta,
                    'tipo_cuenta' => $this->tipo_cuenta,
                    
                    // Campos específicos para oficiales
                    'rango' => $this->rango,
                    'unidad_asignada' => $this->unidad_asignada,
                    'fecha_promocion' => $this->fecha_promocion,
                    'especialidad_policial' => $this->especialidad_policial,
                    'condecoraciones' => $this->condecoraciones,
                    'estado_servicio' => $this->estado_servicio,
                ];

                $oficial = Oficial::updateOrCreate(['id' => $this->oficial_id], $oficialData);

                if ($user && !$user->roles()->exists()) {
                    $user->assignRole('Oficial');
                }

                $user->assignRole('Oficial');
            });

            session()->flash(
                'message',
                $this->oficial_id 
                    ? 'Oficial actualizado correctamente!' 
                    : 'Oficial creado correctamente!'
            );

            $this->closeModal();
            $this->resetInputFields();

        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar: ' . $e->getMessage());
            \Log::error('Error en Oficiales@store', ['error' => $e->getMessage(), 'trace' => $e->getTrace()]);
        }
    }
    
    public $showPasswordFields = false;
    
    public function edit($id)
    {
        $oficial = Oficial::with('user')->findOrFail($id);
        $this->oficial_id = $id;
        $this->codigo = $oficial->codigo;
        $this->dni = $oficial->dni;
        $this->foto = null;
        $this->nombre = $oficial->nombre;
        $this->segundo_nombre = $oficial->segundo_nombre;
        $this->apellido = $oficial->apellido;
        $this->segundo_apellido = $oficial->segundo_apellido;
        $this->fecha_nacimiento = $oficial->fecha_nacimiento;
        $this->residencia = $oficial->residencia;
        $this->estado_civil = $oficial->estado_civil;
        $this->direccion = $oficial->direccion;
        $this->fecha_ingreso = $oficial->fecha_ingreso;
        $this->sexo = $oficial->sexo;
        $this->telefono = $oficial->telefono;
        $this->correo = $oficial->correo;
        $this->estado = $oficial->estado;
        $this->showPasswordFields = false; 
        
        // Campos académicos y profesionales
        $this->nivel_academico = $oficial->nivel_academico;
        $this->especialidad = $oficial->especialidad;
        $this->grado_academico_alto = $oficial->grado_academico_alto;
        $this->pais_grado_academico = $oficial->pais_grado_academico;
        $this->grados_imparte_clase = $oficial->grados_imparte_clase ?? [];
        $this->experiencia_profesional = $oficial->experiencia_profesional;
        $this->fecha_contratacion = $oficial->fecha_contratacion;
        $this->tipo_contrato = $oficial->tipo_contrato;
        $this->salario = $oficial->salario;
        $this->departamento = $oficial->departamento;
        $this->facultad = $oficial->facultad;
        $this->coordinador = $oficial->coordinador;
        $this->certificaciones = $oficial->certificaciones;
        $this->anos_experiencia = $oficial->anos_experiencia;
        $this->experiencia_nes_anos = $oficial->experiencia_nes_anos;
        $this->numero_colegiacion = $oficial->numero_colegiacion;
        $this->hoja_vida_pdf = null; // Reset para archivo nuevo
        
        // Campos bancarios
        $this->banco = $oficial->banco;
        $this->numero_cuenta = $oficial->numero_cuenta;
        $this->tipo_cuenta = $oficial->tipo_cuenta;
        
        // Campos específicos para oficiales
        $this->rango = $oficial->rango;
        $this->unidad_asignada = $oficial->unidad_asignada;
        $this->fecha_promocion = $oficial->fecha_promocion;
        $this->especialidad_policial = $oficial->especialidad_policial;
        $this->condecoraciones = $oficial->condecoraciones;
        $this->estado_servicio = $oficial->estado_servicio;
        
        if ($oficial->user) {
            $this->user_email = $oficial->user->email;
        }

        $this->openModal();
    }
    
    public function delete()
    {
        if ($this->confirmingDelete) {
            $oficial = Oficial::find($this->IdAEliminar);

            if (!$oficial) {
                session()->flash('error', 'Oficial no encontrado.');
                $this->confirmingDelete = false;
                return;
            }

            if ($oficial->user_id) {
                User::find($oficial->user_id)->delete();
            }

            $oficial->forceDelete();
            session()->flash('message', 'Oficial eliminado correctamente!');
            $this->confirmingDelete = false;
        }
    }

    public function confirmDelete($id)
    {
        $oficial = Oficial::find($id);

        if (!$oficial) {
            session()->flash('error', 'Oficial no encontrado.');
            return;
        }

        $this->IdAEliminar = $id;
        $this->nombreAEliminar = $oficial->nombre;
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
        $oficiales = Oficial::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('apellido', 'like', '%' . $this->search . '%')
            ->orWhere('dni', 'like', '%' . $this->search . '%')
            ->orWhere('codigo', 'like', '%' . $this->search . '%')
            ->orWhere('rango', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate($this->perPage);

        $oficialesCount = Oficial::count();
        return view('livewire.oficial.oficiales', [
            'oficiales' => $oficiales,
            'oficialesCount' => $oficialesCount,
        ])->layout('layouts.app');
    }
}