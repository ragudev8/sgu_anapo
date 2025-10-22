# 📋 RUTAS DEL PROYECTO ANAPO

## 🌐 URL Base
**Desarrollo local:** `http://localhost/ANAPO-main`

---

## 🏠 **RUTAS PÚBLICAS** (Sin autenticación)

### 🏛️ Página Principal
- **`/`** - Página de bienvenida

### 📖 Módulo de Reglamentos (Público)
- **`/reglamento`** - Página principal de reglamentos
- **`/reglamento/todos`** - Listado completo de reglamentos
- **`/reglamento/estadisticas`** - Estadísticas de reglamentos
- **`/reglamento/categoria/{categoria}`** - Reglamentos por categoría
- **`/reglamento/{reglamento}`** - Ver reglamento específico
- **`/reglamento/{reglamento}/pdf`** - Descargar PDF del reglamento
- **`/reglamento/api/search`** - API de búsqueda AJAX

### 🔍 Buscador de Faltas (Público)
- **`/buscador-faltas`** - Buscador público de faltas
- **`/buscador-faltas/api/search`** - API de búsqueda de faltas

### 🔗 APIs Públicas
- **`/api/cadetes/search`** - Búsqueda de cadetes
- **`/api/faltas/search`** - Búsqueda de faltas
- **`/api/oficiales/search`** - Búsqueda de oficiales

### 🔧 Debug (Solo en modo desarrollo)
- **`/debug/logs`** - Ver logs de Laravel (auto-refresh cada 10s)

---

## 🔐 **AUTENTICACIÓN** (Laravel Fortify)

### 🚪 Login/Logout
- **`GET /login`** - Página de login
- **`POST /login`** - Procesar login
- **`POST /logout`** - Cerrar sesión

### 📝 Registro
- **`GET /register`** - Página de registro
- **`POST /register`** - Procesar registro

### 🔑 Recuperación de Contraseña
- **`GET /forgot-password`** - Solicitar reset de contraseña
- **`POST /forgot-password`** - Enviar email de reset
- **`GET /reset-password/{token}`** - Formulario de nueva contraseña
- **`POST /reset-password`** - Actualizar contraseña

### 🛡️ Otras
- **`GET /privacy-policy`** - Política de privacidad
- **`GET /sanctum/csrf-cookie`** - Token CSRF para SPA

---

## 🎯 **RUTAS AUTENTICADAS** (Requieren login)

### 🏠 Dashboard Principal
- **`/dashboard`** - Dashboard principal (requiere permiso `estudiante-admin-dashboard`)
- **`/principal`** - Página principal alternativa

### 👤 Gestión de Usuarios y Roles
- **`/users`** - Gestión de usuarios (requiere `admin-admin-users`)
- **`/rol`** - Gestión de roles (requiere `admin-admin-rol`)
- **`/setPerfil/{role_id}`** - Cambiar rol activo

### 🏫 Gestión Académica

#### 📚 Asignaturas y Cursos
- **`/asignatura`** - Gestión de asignaturas
- **`/asignaturaDocente`** - Asignación docente-asignatura
- **`/asignaturaEstudiante`** - Asignación estudiante-asignatura
- **`/programas`** - Programas de formación

#### 👨‍🎓 Estudiantes
- **`/estudiante`** - Gestión de estudiantes
- **`/userEstudiante`** - Vista de estudiante por usuario
- **`/matricula`** - Gestión de matrículas
- **`/matricula-asignaturas`** - Matricular asignaturas (estudiantes)

#### 👨‍🏫 Personal
- **`/docente`** - Gestión de docentes
- **`/oficial`** - Gestión de oficiales

#### 🏛️ Administración Académica
- **`/instituto`** - Información del instituto
- **`/seccion`** - Gestión de secciones
- **`/periodo`** - Gestión de períodos académicos
- **`/promocion`** - Gestión de promociones

### 📊 Notas y Evaluaciones
- **`/notas`** - Gestión de notas (docentes)
- **`/historial-notas`** - Historial de notas
- **`/editarnotas`** - Editar notas
- **`/notas/edit/{asignatura_codigo}/{docente_codigo}`** - Editar notas específicas
- **`/notasEstudiante/{asignaturaEstudianteId}`** - Ver notas (estudiantes)
- **`POST /actualizarNotas`** - Actualizar notas
- **`POST /importar-notas`** - Importar notas masivamente

### 📄 Reportes PDF
- **`/cuadro/pdf/{codigo_asignatura}/{codigo_docente}/{seccion_id}/{periodo_id}`** - Cuadro de notas PDF
- **`/boletas/pdf/{codigo_asignatura}/{codigo_docente}/{seccion_id}/{periodo_id}`** - Boletas PDF
- **`/descargar-historial/{matriculaId}`** - Historial académico PDF

---

## 🚗 **GESTIÓN DE VEHÍCULOS** (Módulo Autenticado)

### 🚙 Gestión Principal
- **`/gestion-vehiculos`** - Lista de vehículos
- **`/gestion-vehiculos/create`** - Crear nuevo vehículo
- **`POST /gestion-vehiculos`** - Guardar vehículo
- **`/gestion-vehiculos/{placa}`** - Ver vehículo específico
- **`/gestion-vehiculos/{placa}/edit`** - Editar vehículo
- **`PUT /gestion-vehiculos/{placa}`** - Actualizar vehículo
- **`DELETE /gestion-vehiculos/{placa}`** - Eliminar vehículo

### 🏢 Categorías de Vehículos
- **`/gestion-vehiculos/inventario`** - Inventario general
- **`/gestion-vehiculos/personales`** - Vehículos personales
- **`/gestion-vehiculos/academia`** - Vehículos de la academia

---

## ⚖️ **GESTIÓN DE FALTAS** (Méritos y Deméritos)

### 📋 Consulta de Faltas
- **`/faltas/historial`** - Historial de faltas
- **`/faltas/leves`** - Faltas leves
- **`/faltas/graves`** - Faltas graves
- **`/faltas/muy-graves`** - Faltas muy graves

### ➕ Registro de Méritos/Deméritos
- **`/faltas/crear-merito`** - Formulario para crear mérito
- **`POST /faltas/crear-merito`** - Guardar mérito
- **`/faltas/crear-demerito`** - Formulario para crear demérito
- **`POST /faltas/crear-demerito`** - Guardar demérito

### 👤 Vista por Cadete
- **`/faltas/cadete/{idCadete}`** - Ver detalles de un cadete específico

---

## 🎫 **MÓDULO DE SOPORTE** (Tickets)

### 🎟️ Gestión de Tickets
- **`/soporte`** - Lista de tickets
- **`/soporte/crear`** - Crear nuevo ticket (requiere `soporte-user-crear-tickets`)
- **`POST /soporte`** - Guardar ticket
- **`/soporte/{ticket}`** - Ver ticket específico
- **`/soporte/{ticket}/editar`** - Editar ticket
- **`PUT /soporte/{ticket}`** - Actualizar ticket
- **`DELETE /soporte/{ticket}`** - Eliminar ticket

### 👨‍💼 Administración de Soporte
- **`/soporte/admin/dashboard`** - Dashboard admin (requiere `soporte-admin-dashboard`)
- **`/soporte/usuario/mis-tickets`** - Mis tickets (requiere `soporte-user-ver-mis-tickets`)
- **`POST /soporte/{ticket}/asignar`** - Asignar ticket (requiere `soporte-admin-asignar-tickets`)

---

## 🏛️ **MÓDULOS ANAPO** (Sistema Integrado)

### 👨‍🎓 Módulo de Cadetes
- **`/anapo/cadetes`** - Lista de cadetes
- **`/anapo/cadetes/create`** - Crear cadete
- **`POST /anapo/cadetes`** - Guardar cadete
- **`/anapo/cadetes/{cadete}`** - Ver cadete
- **`/anapo/cadetes/{cadete}/edit`** - Editar cadete
- **`PUT /anapo/cadetes/{cadete}`** - Actualizar cadete
- **`DELETE /anapo/cadetes/{cadete}`** - Eliminar cadete
- **`POST /anapo/cadetes/{cadete}/merito-demerito`** - Agregar mérito/demérito
- **`/anapo/cadetes/estadisticas/dashboard`** - Dashboard estadísticas

### 🚗 Módulo de Vehículos ANAPO
- **`/anapo/vehiculos`** - Lista de vehículos
- **`/anapo/vehiculos/create`** - Crear vehículo
- **`POST /anapo/vehiculos`** - Guardar vehículo
- **`/anapo/vehiculos/{vehiculo}`** - Ver vehículo
- **`/anapo/vehiculos/{vehiculo}/edit`** - Editar vehículo
- **`PUT /anapo/vehiculos/{vehiculo}`** - Actualizar vehículo
- **`DELETE /anapo/vehiculos/{vehiculo}`** - Eliminar vehículo
- **`/anapo/vehiculos/dashboard/estadisticas`** - Dashboard estadísticas
- **`/anapo/vehiculos/api/search`** - API de búsqueda

---

## 🔌 **API ROUTES**

### 🔐 Autenticación API
- **`GET /api/user`** - Obtener usuario autenticado (requiere token Sanctum)

---

## ⚡ **LIVEWIRE ROUTES** (AJAX)

### 🔄 Sistema Livewire
- **`GET /livewire/livewire.js`** - JavaScript de Livewire
- **`GET /livewire/livewire.min.js.map`** - Source map
- **`POST /livewire/update`** - Actualizaciones AJAX
- **`POST /livewire/upload-file`** - Subida de archivos
- **`GET /livewire/preview-file/{filename}`** - Vista previa de archivos

---

## 🛡️ **PERMISOS IMPORTANTES**

### 🔑 Permisos por Módulo
- **Admin:** `admin-admin-*` (usuarios, roles, estudiantes, docentes, etc.)
- **Docente:** `docente-admin-*` (notas, historial-notas, etc.)
- **Estudiante:** `estudiante-admin-*` (dashboard, notas, matrícula)
- **Soporte:** `soporte-admin-*` y `soporte-user-*`

### 🎭 Roles del Sistema
1. **root** - Acceso completo
2. **Administrador** - Gestión administrativa
3. **Docente** - Gestión académica
4. **Oficial** - Gestión de cadetes y disciplina
5. **Estudiante** - Vista estudiantil
6. **Cadete** - Vista de cadete
7. **Auxiliar** - Funciones auxiliares

---

## 📱 **CREDENCIALES DE ACCESO**

### 🔐 Usuario Root
- **Email:** `admin@gmail.com`
- **Password:** `12345678`
- **Rol:** root (todos los permisos)

---

## 🌍 **URLs COMPLETAS PARA DESARROLLO LOCAL**

```
Base URL: http://localhost/ANAPO-main

Ejemplos:
- Dashboard: http://localhost/ANAPO-main/dashboard
- Tickets: http://localhost/ANAPO-main/soporte
- Reglamentos: http://localhost/ANAPO-main/reglamento
- Login: http://localhost/ANAPO-main/login
```

---

**📅 Documento generado:** 18 de Septiembre 2025
**🔧 Sistema:** Laravel 11 + Livewire + MySQL
**🗄️ Base de datos:** saauanapo (MySQL local)

---

*Este documento contiene todas las rutas disponibles en el proyecto ANAPO. Para acceso completo, usar las credenciales del usuario root proporcionadas.*