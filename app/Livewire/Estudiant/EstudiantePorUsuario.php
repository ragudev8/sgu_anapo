<?php

namespace App\Livewire\Estudiant;

use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
//#[Lazy()]
class EstudiantePorUsuario extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $search, $user_id, $estudiante_id, $created_at, $codigo, $fecha_ingreso, $dni, $foto, $nombre, $apellido, $fecha_nacimiento, $residencia, $sexo, $telefono, $correo, $estado = 1, $user_password;

    public $isOpen = false;

    public function closeModal()
    {
        redirect('dashboard');
        $this->resetInputFields();
    }

    public function resetInputFields()
    {
        $this->estudiante_id = null;
        $this->codigo = '';
        $this->dni = '';
        $this->foto = '';
        $this->nombre = '';
        $this->apellido = '';
        $this->fecha_nacimiento = '';
        $this->residencia = '';
        $this->fecha_ingreso = '';
        $this->sexo = '';
        $this->telefono = '';
        $this->correo = '';
        $this->estado = '';
        $this->user_password = '';
    }

    private function generateRandomPassword()
    {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $password = '';

        for ($i = 0; $i < 4; $i++) {
            $password .= $letters[rand(0, strlen($letters) - 1)];
        }

        for ($i = 0; $i < 4; $i++) {
            $password .= $numbers[rand(0, strlen($numbers) - 1)];
        }

        return str_shuffle($password);
    }

    public function store()
    {
        $this->validate([
            'codigo' => [
                'nullable',
                'string',
                'max:255',
                'unique:estudiantes,codigo,' . $this->estudiante_id,
            ],
            'dni' => [
                'required',
                'string',
                'max:255',
                'unique:estudiantes,dni,' . $this->estudiante_id,
            ],
            'foto' => 'nullable|image',
            'nombre' => 'required',
            'apellido' => 'required',
            'fecha_nacimiento' => 'required',
            'residencia' => 'required|string|max:255',
            'sexo' => 'required',
            'telefono' => 'required',
            'correo' => 'required',

        ]);
        // Manejo de archivo foto
        if ($this->foto) {
            // Guardamos el archivo en la carpeta dentro de storage/app/public
            $this->foto = $this->foto->store('estudiantesFotos', 'public');
        } elseif ($this->estudiante_id) {
            $estudiante = Estudiante::findOrFail($this->estudiante_id);
            $this->foto = $estudiante->foto;
        }
            // Crear usuario automáticamente si no existe el estudiante
            $studentUser = null;
            if (!$this->estudiante_id) {
                $generatedPassword = $this->user_password ?: $this->generateRandomPassword();

                $estudianteRole = \Spatie\Permission\Models\Role::where('name', 'Estudiante')->first();
                $userData = [
                    'name' => $this->nombre . ' ' . $this->apellido,
                    'email' => $this->correo,
                    'active' => $this->estado,
                    'active_role_id' => $estudianteRole ? $estudianteRole->id : null,
                    'generated_password' => $generatedPassword,
                    'password' => Hash::make($generatedPassword),
                ];

                $studentUser = User::create($userData);
                $studentUser->assignRole('Estudiante');
            }

            $this->user_id = $studentUser ? $studentUser->id : Auth::user()->id;

            Estudiante::updateOrCreate(['id' => $this->estudiante_id], [
            'user_id' => $this->user_id,
            'codigo' => $this->codigo ?: '',
            'dni' => $this->dni,
            'foto' => $this->foto ? str_replace('public/', 'storage/', $this->foto) : null,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'residencia' => $this->residencia,
            'fecha_ingreso' => now(),
            'sexo' => $this->sexo,
            'telefono' => $this->telefono,
            'correo' => $this->correo,
            'estado'         => $this->estado,
        ]);

        session()->flash(
            'message',
            $this->estudiante_id ? 'Estudiante actualizado correctamente!' : 'Estudiante creado correctamente!'
        );

        $this->closeModal();
        $this->resetInputFields();
    }

    public function placeholder()
    {
        return view('livewire.Placeholder.loader')->layout('layouts.app');
    }
   
    public function render()
    {
        return view('livewire.estudiant.estudiante-por-usuario')->layout('layouts.app');
    }
}
