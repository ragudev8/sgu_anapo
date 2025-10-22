<?php


use App\Http\Controllers\SetRoleController;
use App\Http\Controllers\CadetesController;
use App\Http\Controllers\VehiculosController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\InventarioAcademiaController;
use App\Http\Controllers\FaltasController;
use App\Http\Controllers\FaltasPublicasController;
use App\Http\Controllers\TicketSoporteController;
use App\Livewire\Asignatura\Asignaturas;
use App\Livewire\Estudiant\EstudiantePorUsuario;
use App\Livewire\Instituto\Instituto;
use App\Livewire\Seccion\Secciones;
use App\Livewire\Periodo\Periodos;
use App\Livewire\AsignaturaEstudiante\AsignaturaEstudiantes;
use App\Livewire\Docente\Docentes;
use App\Livewire\Estudiant\Estudiants;
use App\Livewire\Matricula\Matriculas;
use App\Livewire\Nota\Notas;
use App\Livewire\Nota\HistorialNotas;
use App\Livewire\Nota\EditarNotas;
use App\Livewire\Principal\Principales;
use App\Livewire\ProgramaFormacion\ProgramaFormaciones;
use App\Livewire\Usuario\Usuario;
use App\Livewire\VistaNotasEstudiantes\VistaNotaEstudiantes;
use App\Models\AsignaturaEstudiante;
use App\Http\Controllers\ReporteNotasController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Rol\Roles;
use App\Livewire\AsignaturaDocente\AsignaturaDocentes;
use App\Livewire\Promocion\Promociones;
use App\Livewire\Estudiante\MatriculaAsignaturas;

Route::get('/', function () {
    return view('welcome');
});

// Rutas públicas del módulo de Reglamento (SIN AUTENTICACIÓN)
Route::prefix('reglamento')->name('reglamento.')->group(function () {
    Route::get('/', [App\Http\Controllers\ReglamentoController::class, 'index'])->name('index');
    Route::get('/todos', [App\Http\Controllers\ReglamentoController::class, 'todos'])->name('todos');
    Route::get('/estadisticas', [App\Http\Controllers\ReglamentoController::class, 'estadisticas'])->name('estadisticas');
    
    // API pública para búsquedas AJAX
    Route::get('/api/search', [App\Http\Controllers\ReglamentoController::class, 'apiSearch'])->name('api.search');
    
    // Rutas específicas al final para evitar conflictos
    Route::get('/categoria/{categoria}', [App\Http\Controllers\ReglamentoController::class, 'categoria'])->name('categoria');
    Route::get('/{reglamento}/pdf', [App\Http\Controllers\ReglamentoController::class, 'descargarPdf'])->name('pdf');
    Route::get('/{reglamento}', [App\Http\Controllers\ReglamentoController::class, 'show'])->name('show');
});

// Rutas públicas del buscador de faltas (SIN AUTENTICACIÓN)
Route::prefix('buscador-faltas')->name('faltas-publicas.')->group(function () {
    Route::get('/', [FaltasPublicasController::class, 'index'])->name('index');
    Route::get('/api/search', [FaltasPublicasController::class, 'apiSearch'])->name('api.search');
});

// API routes para buscadores asíncronos (SIN AUTENTICACIÓN)
Route::prefix('api')->group(function () {
    Route::get('/cadetes/search', [CadetesController::class, 'apiSearch'])->name('api.cadetes.search');
    Route::get('/faltas/search', [FaltasController::class, 'apiSearch'])->name('api.faltas.search');
    Route::get('/oficiales/search', [FaltasController::class, 'apiOficialesSearch'])->name('api.oficiales.search');
});

/*Route::get('/logout', function () {
    if (Auth::check()) { // Verifica si el usuario está autenticado
        Auth::logout(); // Cierra la sesión
        return redirect('/'); // Redirige al inicio
    }

    return redirect()->route('login'); // Si no está autenticado, redirige a la página de login
})->name('logout');*/

// Ruta para ver logs (solo en modo debug)
Route::get('/debug/logs', function () {
    if (!config('app.debug')) {
        abort(404);
    }
    
    $logPath = storage_path('logs/laravel.log');
    
    if (!file_exists($logPath)) {
        return '<h1>No log file found</h1>';
    }
    
    $logs = file_get_contents($logPath);
    
    return '<html>
        <head>
            <title>Laravel Logs</title>
            <style>
                body { font-family: monospace; background: #1a1a1a; color: #00ff00; padding: 20px; }
                .error { color: #ff6b6b; }
                .warning { color: #feca57; }
                .info { color: #48cae4; }
                .debug { color: #a8e6cf; }
                pre { white-space: pre-wrap; word-wrap: break-word; }
                .refresh { position: fixed; top: 10px; right: 10px; background: #007bff; color: white; padding: 10px; text-decoration: none; border-radius: 5px; }
            </style>
            <script>
                setTimeout(function(){ location.reload(); }, 10000); // Auto refresh cada 10 segundos
            </script>
        </head>
        <body>
            <a href="/debug/logs" class="refresh">🔄 Refresh</a>
            <h1>📋 Laravel Logs - Auto refresh every 10s</h1>
            <pre>' . htmlspecialchars($logs) . '</pre>
        </body>
    </html>';
})->name('debug.logs');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/cuadro/pdf/{codigo_asignatura}/{codigo_docente}/{seccion_id}/{periodo_id}', [ReporteNotasController::class, 'cuadro'])->name('cuadro.pdf');
    
    Route::get('/boletas/pdf/{codigo_asignatura}/{codigo_docente}/{seccion_id}/{periodo_id}', [ReporteNotasController::class, 'boletas'])->name('boletas.pdf');

    Route::get('/dashboard', Principales::class)
    ->name('dashboard')
    ->middleware('can:estudiante-admin-dashboard');
    
    Route::get('/principal', Principales::class)
    ->name('principal');
    
    Route::get('/notasEstudiante/{asignaturaEstudianteId}', VistaNotaEstudiantes::class)
    ->name('notasEstudiante')
    ->middleware('can:estudiante-admin-notasestudiante');
    
    Route::get('/matricula-asignaturas', MatriculaAsignaturas::class)
    ->name('matricula-asignaturas')
    ->middleware('can:estudiante-admin-matricularasignatura');
    

    Route::get('/descargar-historial/{matriculaId}', [App\Http\Controllers\PDFController::class, 'generarHistorial'])
     ->name('descargarHistorial')
     ->middleware('auth');
     
    Route::get('/rol', Roles::class)
    ->name('rol')
    ->middleware('can:admin-admin-rol');
    
    Route::get('/instituto', Instituto::class)
    ->name('instituto')
    ->middleware('can:admin-admin-instituto');
    
    Route::get('/notas', Notas::class)
    ->name('notas')
    ->middleware('can:docente-admin-notas');

    Route::get('/historial-notas', HistorialNotas::class)
    ->name('historial-notas')
    ->middleware('can:docente-admin-notas');
    
    Route::get('/editarnotas', Notas::class)
    ->name('editarnotas')
    ->middleware('can:docente-admin-editarnotas');
    
    Route::get('/docente', Docentes::class)
    ->name('docente')
    ->middleware('can:admin-admin-docente');
    
    Route::get('/oficial', \App\Livewire\Oficial\Oficiales::class)
    ->name('oficial')
    ->middleware('can:admin-admin-oficial');
    
    Route::get('/estudiante', Estudiants::class)
    ->name('estudiante')
    ->middleware('can:admin-admin-estudiante');

    Route::get('/userEstudiante', EstudiantePorUsuario::class)
    ->name('userEstudiante')
    ->middleware('can:estudiante-admin-userestudiante');

    // Rutas para gestión de cadetes de servicio desde estudiantes
    Route::post('estudiantes/asignar-cadete-servicio', [InventarioAcademiaController::class, 'asignarCadeteDesdeEstudiante'])->name('estudiantes.asignar-cadete-servicio');
    Route::patch('estudiantes/finalizar-servicio/{cadete}', [InventarioAcademiaController::class, 'finalizarServicio'])->name('estudiantes.finalizar-servicio');
   
    Route::get('/asignatura', Asignaturas::class)
    ->name('asignatura')
    ->middleware('can:admin-admin-asignatura');
    
    Route::get('/seccion', Secciones::class)
    ->name('seccion')
    ->middleware('can:admin-admin-seccion');

    Route::get('/periodo', Periodos::class)
    ->name('periodo')
    ->middleware('can:admin-admin-periodo');
    
    Route::get('/asignaturaDocente', AsignaturaDocentes::class)
    ->name('asignaturaDocente')
    ->middleware('can:admin-admin-asignaturaDocente');
    
    Route::get('/asignaturaEstudiante', AsignaturaEstudiantes::class)
    ->name('asignaturaEstudiante')
    ->middleware('can:admin-admin-asignaturaestudiante');
    
    Route::get('/matricula', Matriculas::class)
    ->name('matricula')
    ->middleware('can:admin-admin-matricula');
    
    Route::get('/promocion', Promociones::class)
    ->name('promocion')
    ->middleware('can:admin-admin-promocion');
    
    Route::get('/programas', ProgramaFormaciones::class)
    ->name('programas')
    ->middleware('can:admin-admin-programas');
    
    Route::post('/actualizarNotas', [Notas::class, 'actualizarNotas'])
    ->name('actualizarNotas')
    ->middleware('can:docente-admin-actualizarnotas');
    
    Route::post('/importar-notas', [Notas::class, 'import'])
    ->name('notas.import')
    ->middleware('can:docente-admin-importarnotas');
    
    Route::get('/notas/edit/{asignatura_codigo}/{docente_codigo}', Notas::class)
    ->name('notas.edit')
    ->middleware('can:admin-admin-notasedit');

    Route::get('/users', Usuario::class)
    ->name('users')
    ->middleware('can:admin-admin-users');

    Route::get('setPerfil/{role_id}', [SetRoleController::class, 'SetRole'])
        ->name('setrole')
        ->middleware('active.role.permission:admin-admin-users');


    // Rutas para gestión de faltas (méritos y deméritos)
    Route::prefix('faltas')->name('faltas.')->group(function () {
        Route::get('/historial', [FaltasController::class, 'historial'])->name('historial');
        Route::get('/leves', [FaltasController::class, 'leves'])->name('leves');
        Route::get('/graves', [FaltasController::class, 'graves'])->name('graves');
        Route::get('/muy-graves', [FaltasController::class, 'muyGraves'])->name('muy-graves');
        
        // Formularios para crear méritos y deméritos
        Route::get('/crear-merito', [FaltasController::class, 'crearMerito'])->name('crear-merito');
        Route::post('/crear-merito', [FaltasController::class, 'storeMerito'])->name('store-merito');
        Route::get('/crear-demerito', [FaltasController::class, 'crearDemerito'])->name('crear-demerito');
        Route::post('/crear-demerito', [FaltasController::class, 'storeDemerito'])->name('store-demerito');
        
        // Ver detalles de un cadete específico
        Route::get('/cadete/{idCadete}', [FaltasController::class, 'verCadete'])->name('ver-cadete');
    });

    // Rutas para el módulo de soporte
    Route::prefix('soporte')->name('soporte.')->group(function () {
        Route::get('/', [TicketSoporteController::class, 'index'])->name('index');
        Route::get('/crear', [TicketSoporteController::class, 'create'])->name('create')->middleware('active.role.permission:soporte-user-crear-tickets');
        Route::post('/', [TicketSoporteController::class, 'store'])->name('store')->middleware('active.role.permission:soporte-user-crear-tickets');
        Route::get('/{ticket}', [TicketSoporteController::class, 'show'])->name('show');
        Route::get('/{ticket}/editar', [TicketSoporteController::class, 'edit'])->name('edit')->middleware('active.role.permission:soporte-user-crear-tickets');
        Route::put('/{ticket}', [TicketSoporteController::class, 'update'])->name('update');
        Route::delete('/{ticket}', [TicketSoporteController::class, 'destroy'])->name('destroy')->middleware('active.role.permission:soporte-user-crear-tickets');
        Route::get('/admin/dashboard', [TicketSoporteController::class, 'dashboard'])->name('dashboard')->middleware('active.role.permission:soporte-admin-dashboard');
        Route::get('/usuario/mis-tickets', [TicketSoporteController::class, 'misTickets'])->name('mis-tickets')->middleware('active.role.permission:soporte-user-ver-mis-tickets');
        Route::post('/{ticket}/asignar', [TicketSoporteController::class, 'asignar'])->name('asignar')->middleware('active.role.permission:soporte-admin-asignar-tickets');
    });

    // Rutas para módulos integrados de ANAPO
    Route::prefix('anapo')->group(function () {
        // Módulo de Cadetes
        Route::resource('cadetes', CadetesController::class);
        Route::post('cadetes/{cadete}/merito-demerito', [CadetesController::class, 'agregarMeritoDemerito'])
            ->name('cadetes.merito-demerito');
        Route::get('cadetes/estadisticas/dashboard', [CadetesController::class, 'estadisticas'])
            ->name('cadetes.estadisticas');

        // Módulo de Vehículos
        Route::resource('vehiculos', VehiculosController::class);
        Route::get('vehiculos/dashboard/estadisticas', [VehiculosController::class, 'dashboard'])
            ->name('vehiculos.dashboard');
        Route::get('vehiculos/api/search', [VehiculosController::class, 'apiSearch'])
            ->name('vehiculos.api.search');

        // Rutas para gestión de vehículos
        Route::get('gestion-vehiculos/personales', [VehiculoController::class, 'personales'])->name('gestion.vehiculos.personales');
        Route::get('gestion-vehiculos/academia', [VehiculoController::class, 'academia'])->name('gestion.vehiculos.academia');

        // Rutas para inventario de vehículos de academia (ANTES de las rutas con parámetros)
        Route::get('gestion-vehiculos/inventario-academia', [InventarioAcademiaController::class, 'inventario'])->name('gestion.vehiculos.inventario-academia');
        Route::get('gestion-vehiculos/registros-mision', [InventarioAcademiaController::class, 'registrosMision'])->name('gestion.vehiculos.registros-mision');
        Route::get('gestion-vehiculos/dashboard-inventario', [InventarioAcademiaController::class, 'dashboard'])->name('gestion.vehiculos.dashboard-inventario');
        Route::post('gestion-vehiculos/registrar-movimiento', [InventarioAcademiaController::class, 'registrarMovimiento'])->name('gestion.vehiculos.registrar-movimiento');
        Route::get('gestion-vehiculos/estado-vehiculo/{placa}', [InventarioAcademiaController::class, 'estadoVehiculo'])->name('gestion.vehiculos.estado-vehiculo');

        // Rutas con parámetros dinámicos (DESPUÉS de las rutas específicas)
        Route::get('gestion-vehiculos/{placa}', [VehiculoController::class, 'show'])->name('gestion.vehiculos.show');
        Route::get('gestion-vehiculos/{placa}/edit', [VehiculoController::class, 'edit'])->name('gestion.vehiculos.edit');
        Route::put('gestion-vehiculos/{placa}', [VehiculoController::class, 'update'])->name('gestion.vehiculos.update');
        Route::delete('gestion-vehiculos/{placa}', [VehiculoController::class, 'destroy'])->name('gestion.vehiculos.destroy');
    });

    // Rutas para reportes
    Route::get('reportes/vehiculos', [InventarioAcademiaController::class, 'reporteVehiculos'])->name('reportes.vehiculos');
});
