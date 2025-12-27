# 📋 DOCUMENTO DE REQUERIMIENTOS DEL SISTEMA ANAPO

## SISTEMA ACADÉMICO Y DE GESTIÓN INTEGRAL

---

## 📑 TABLA DE CONTENIDOS

1. [Información General del Proyecto](#1-información-general-del-proyecto)
2. [Alcance del Sistema](#2-alcance-del-sistema)
3. [Requerimientos Funcionales](#3-requerimientos-funcionales)
4. [Requerimientos No Funcionales](#4-requerimientos-no-funcionales)
5. [Módulos del Sistema](#5-módulos-del-sistema)
6. [Modelos de Datos](#6-modelos-de-datos)
7. [Casos de Uso](#7-casos-de-uso)
8. [Interfaces de Usuario](#8-interfaces-de-usuario)
9. [Seguridad y Permisos](#9-seguridad-y-permisos)
10. [Integraciones](#10-integraciones)
11. [Reportes y Estadísticas](#11-reportes-y-estadísticas)
12. [Requisitos Técnicos](#12-requisitos-técnicos)

---

## 1. INFORMACIÓN GENERAL DEL PROYECTO

### 1.1 Nombre del Proyecto
**ANAPO** - Sistema Académico y de Gestión Integral

### 1.2 Descripción
Sistema web integral para la gestión académica, administrativa y disciplinaria de una institución educativa policial, que incluye módulos de estudiantes, docentes, calificaciones, vehículos, reglamentos, faltas disciplinarias y soporte técnico.

### 1.3 Objetivo General
Desarrollar una plataforma web robusta que permita la administración completa de procesos académicos, gestión de vehículos, control disciplinario y soporte técnico, proporcionando herramientas eficientes para estudiantes, docentes, oficiales y administradores.

### 1.4 Objetivos Específicos

1. **Académico:** Gestionar estudiantes, docentes, asignaturas, matrículas y calificaciones
2. **Vehículos:** Administrar inventario de vehículos y registros de misiones
3. **Disciplinario:** Controlar faltas, méritos, deméritos y reglamentos
4. **Soporte:** Gestionar tickets de soporte técnico con seguimiento
5. **Reportes:** Generar reportes académicos, estadísticas y PDFs

### 1.5 Usuarios del Sistema

| Rol | Descripción | Nivel de Acceso |
|-----|-------------|-----------------|
| **Administrador** | Gestión completa del sistema | Total |
| **Docente** | Gestión de calificaciones y asignaturas | Académico |
| **Estudiante** | Consulta de calificaciones y reglamentos | Lectura |
| **Cadete** | Estudiante con perfil militar | Lectura + Servicios |
| **Oficial** | Gestión disciplinaria y vehículos | Disciplinario |
| **Auxiliar** | Funciones administrativas limitadas | Limitado |
| **root** | Superadministrador del sistema | Absoluto |

### 1.6 Tecnologías Utilizadas

- **Framework Backend:** Laravel 12.x
- **Lenguaje:** PHP 8.2+
- **Base de Datos:** MySQL 8.0+ / MariaDB 10.6+
- **Frontend Dinámico:** Livewire 3.x
- **Autenticación:** Laravel Fortify + Jetstream
- **Permisos:** Spatie/Laravel-Permission
- **UI Framework:** Tailwind CSS 3.x
- **Bundler:** Vite 6.x
- **PDF Generation:** DomPDF
- **Excel:** Maatwebsite/Excel

---

## 2. ALCANCE DEL SISTEMA

### 2.1 Dentro del Alcance

✅ **Módulo Académico**
- Gestión de estudiantes, docentes y oficiales
- Administración de asignaturas, períodos y programas
- Sistema de matrículas
- Registro y cálculo de calificaciones
- Historial académico
- Generación de reportes PDF

✅ **Módulo de Vehículos**
- Inventario completo de vehículos
- Estados de vehículos
- Registros de misiones (entradas/salidas)
- Cálculo automático de consumo
- Control de mantenimiento
- Dashboard de estadísticas

✅ **Módulo de Faltas y Reglamentos**
- Catálogo de faltas (leves, graves, muy graves)
- Sistema de méritos y deméritos
- Perfiles de cadetes
- Gestión de reglamentos con PDF
- Búsqueda pública de reglamentos
- Artículos de reglamentos

✅ **Módulo de Soporte Técnico**
- Sistema de tickets
- Asignación de tickets
- Priorización y categorización
- Dashboard de soporte
- Adjuntos en tickets

✅ **Sistema de Autenticación y Permisos**
- Login/Logout
- Registro de usuarios
- Roles y permisos granulares
- Rol activo seleccionable
- Two-factor authentication (opcional)
- Recuperación de contraseña

✅ **Reportes y Estadísticas**
- Dashboards por rol
- Reportes académicos en PDF
- Estadísticas de vehículos
- Métricas de soporte

### 2.2 Fuera del Alcance

❌ Aplicación móvil nativa
❌ Integración con sistemas externos de pago
❌ Sistema de video conferencias
❌ Chat en tiempo real
❌ Notificaciones push móviles
❌ API pública para terceros

### 2.3 Limitaciones

- El sistema está diseñado para uso en red local o servidor web
- Requiere navegador web moderno (Chrome 90+, Firefox 88+, Edge 90+)
- Los archivos adjuntos tienen límites de tamaño (5-10MB según tipo)
- Las imágenes se optimizan automáticamente
- Rate limiting en APIs públicas

---

## 3. REQUERIMIENTOS FUNCIONALES

### 3.1 Módulo Académico

#### RF-001: Gestión de Estudiantes
**Prioridad:** Alta
**Descripción:** El sistema debe permitir registrar, editar, visualizar y eliminar estudiantes.

**Criterios de Aceptación:**
- Registro con validación de DNI único
- Generación automática de código de estudiante
- Captura de datos personales completos
- Asociación con usuario del sistema
- Soft delete (eliminación lógica)
- Auditoría de cambios (created_by, updated_by)
- Búsqueda por nombre, DNI o código
- Filtrado por estado, nivel, programa

**Campos Requeridos:**
- Código (generado automáticamente)
- DNI (único, validado)
- Nombres y apellidos
- Sexo
- Fecha de nacimiento
- Teléfono
- Correo electrónico
- Dirección y residencia
- Fecha de ingreso

#### RF-002: Gestión de Docentes
**Prioridad:** Alta
**Descripción:** El sistema debe permitir administrar docentes con creación automática de credenciales.

**Criterios de Aceptación:**
- Registro completo de información personal y académica
- Generación automática de usuario y contraseña
- Contraseña de 8 caracteres (4 letras mayúsculas + 4 números mezclados)
- Almacenamiento de contraseña generada para mostrar al crear
- Carga de foto de perfil (max 5MB)
- Carga de hoja de vida PDF (max 10MB)
- Registro de información bancaria
- Asignación a programas de formación
- Búsqueda y filtrado
- Soft delete con auditoría

**Campos Requeridos:**
- Código de docente
- DNI único
- Nombres y apellidos (doble)
- Nivel académico
- Especialidad
- Años de experiencia
- Fecha de contratación
- Tipo de contrato
- Salario
- Información bancaria

#### RF-003: Gestión de Asignaturas
**Prioridad:** Alta
**Descripción:** El sistema debe permitir crear y gestionar asignaturas con sus requisitos.

**Criterios de Aceptación:**
- Registro con código único
- Configuración de créditos y horas
- Asignación de requisitos previos (asignaturas)
- Asociación con programa de formación
- Estado activo/inactivo
- Asignación de docentes (many-to-many)
- Asignación de estudiantes (many-to-many)
- Auditoría completa

**Campos Requeridos:**
- Código de asignatura
- Nombre
- Descripción
- Créditos
- Horas teóricas
- Horas prácticas
- Programa de formación
- Estado

#### RF-004: Sistema de Matrículas
**Prioridad:** Alta
**Descripción:** El sistema debe gestionar la matriculación de estudiantes en programas.

**Criterios de Aceptación:**
- Matricular estudiante en programa de formación
- Estados: Activa, Suspendida, Cancelada, Graduado
- Fecha de matrícula automática
- Motivo y observación del estado
- Relación con instituto
- Historial de cambios de estado
- Validación: un estudiante puede tener múltiples matrículas en el tiempo
- Búsqueda por estudiante, programa, estado

**Estados:**
1. Activa
2. Suspendida
3. Cancelada
4. Graduado

#### RF-005: Registro de Calificaciones
**Prioridad:** Alta
**Descripción:** El sistema debe permitir el registro de calificaciones con cálculo automático de promedios.

**Criterios de Aceptación:**
- Registro de tres parciales
- Registro de asistencia
- Registro de recuperación (opcional)
- Cálculo automático de promedio:
  - Con 2 parciales: (P1 + P2) / 2
  - Con 3 parciales: (P1 + P2 + P3) / 3
  - Con recuperación: reemplaza el parcial más bajo
- Validación de rangos (0-100)
- Asociación con asignatura, estudiante, período, sección
- Solo el docente asignado puede calificar
- Historial de modificaciones
- Importación masiva de notas (Excel)
- Exportación de formato de notas

**Campos:**
- Primer parcial (0-100)
- Segundo parcial (0-100)
- Tercer parcial (0-100)
- Asistencia (0-100)
- Recuperación (0-100, opcional)
- Promedio (calculado)

#### RF-006: Historial Académico
**Prioridad:** Media
**Descripción:** El sistema debe mostrar el historial completo de calificaciones de un estudiante.

**Criterios de Aceptación:**
- Vista de todas las asignaturas cursadas
- Calificaciones por período
- Cálculo de índice académico ponderado
- Índice = Σ(promedio × créditos) / Σ(créditos)
- Filtrado por período
- Exportación a PDF
- Búsqueda por asignatura

#### RF-007: Gestión de Períodos Académicos
**Prioridad:** Alta
**Descripción:** El sistema debe gestionar períodos académicos.

**Criterios de Aceptación:**
- Creación con nombre, fecha inicio, fecha fin
- Estado activo/inactivo
- Solo un período activo a la vez
- Relación con asignaturas y calificaciones
- Validación de fechas (fin > inicio)

#### RF-008: Programas de Formación
**Prioridad:** Alta
**Descripción:** El sistema debe gestionar programas de formación.

**Criterios de Aceptación:**
- Registro con código único
- Tipo de programa
- Porcentaje de aprobación requerido
- Fechas de aprobación y finalización
- Asociación con instituto
- Relación con asignaturas, estudiantes, docentes

#### RF-009: Secciones
**Prioridad:** Media
**Descripción:** El sistema debe gestionar secciones académicas.

**Criterios de Aceptación:**
- Creación de secciones (A, B, C, etc.)
- Estado activo/inactivo
- Relación con asignaturas y estudiantes

### 3.2 Módulo de Vehículos

#### RF-010: Inventario de Vehículos
**Prioridad:** Alta
**Descripción:** El sistema debe gestionar el inventario completo de vehículos.

**Criterios de Aceptación:**
- Identificación única por placa
- Registro de más de 20 campos
- Estados: Operativo, En Mantenimiento, Fuera de Servicio, En Reparación
- Búsqueda por placa, marca, modelo
- Filtrado por tipo y estado
- Asignación de responsable
- Control de documentos (seguro, tarjeta de circulación)
- Alertas de vencimiento de documentos
- Planificación de mantenimiento
- Dashboard con estadísticas

**Campos Principales:**
- Placa (PK, única)
- Marca
- Modelo
- Tipo
- Año
- Color
- Motor
- Número de chasis
- Registro
- Equipo
- Responsable
- Estado
- Consumo promedio
- Kilometraje
- Fecha último mantenimiento
- Fecha próximo mantenimiento
- Número de seguro
- Vencimiento de seguro
- Tarjeta de circulación
- Vencimiento de tarjeta

#### RF-011: Registros de Misiones
**Prioridad:** Alta
**Descripción:** El sistema debe registrar salidas y entradas de vehículos en misiones.

**Criterios de Aceptación:**
- Registro de salida:
  - Placa del vehículo
  - Usuario conductor
  - Fecha y hora de salida
  - Kilometraje inicial
  - Combustible inicial
  - Destino
  - Motivo de la misión
- Registro de entrada:
  - Fecha y hora de entrada
  - Kilometraje final
  - Combustible final
  - Estado del vehículo al regresar
  - Observaciones
- Cálculo automático:
  - Consumo = Combustible inicial - Combustible final
  - Distancia = Kilometraje final - Kilometraje inicial
  - Tiempo = Hora entrada - Hora salida
- Validación: no permitir nueva salida si hay misión abierta
- Historial de misiones por vehículo
- Filtrado por fechas, vehículo, usuario

#### RF-012: Estados de Vehículos
**Prioridad:** Media
**Descripción:** El sistema debe gestionar estados de vehículos.

**Criterios de Aceptación:**
- Estados predefinidos:
  1. Operativo
  2. En Mantenimiento
  3. Fuera de Servicio
  4. En Reparación
- Permitir crear nuevos estados
- Relación con vehículos

#### RF-013: Dashboard de Vehículos
**Prioridad:** Media
**Descripción:** El sistema debe mostrar estadísticas de vehículos.

**Criterios de Aceptación:**
- Total de vehículos
- Vehículos operativos
- Distribución por tipo (gráfico)
- Distribución por estado (gráfico)
- Mantenimientos próximos (30 días)
- Documentos por vencer (30 días)
- Lista de vehículos en misión

### 3.3 Módulo de Faltas y Reglamentos

#### RF-014: Catálogo de Faltas
**Prioridad:** Alta
**Descripción:** El sistema debe gestionar un catálogo de faltas disciplinarias.

**Criterios de Aceptación:**
- Tipos de faltas:
  1. Leves (Artículo 98)
  2. Graves (Artículo 111)
  3. Muy Graves (Artículo 115)
- Campos:
  - Número de falta
  - Descripción
  - Sanción
  - Deméritos asignados
- Búsqueda por descripción, tipo, deméritos
- Filtrado por tipo
- Scopes: `leves()`, `graves()`, `muyGraves()`

#### RF-015: Sistema de Méritos y Deméritos
**Prioridad:** Alta
**Descripción:** El sistema debe registrar méritos y deméritos de cadetes.

**Criterios de Aceptación:**
- Registro de mérito:
  - Usuario que recibe
  - Usuario que otorga
  - Título
  - Descripción
  - Fecha
  - Puntos (1-10)
  - Categoría
  - Observaciones
- Registro de demérito:
  - Usuario que recibe
  - Usuario que otorga (oficial)
  - Falta asociada (opcional)
  - Título
  - Descripción
  - Fecha
  - Puntos (1-10)
  - Gravedad: Leve, Moderada, Grave, Muy Grave
  - Observaciones
- Cálculo automático de puntaje total por cadete
- Puntaje total = Σ méritos - Σ deméritos
- Historial completo con quién otorgó
- Filtrado por tipo, gravedad, fecha
- Solo activos por defecto

#### RF-016: Perfil de Cadete
**Prioridad:** Media
**Descripción:** El sistema debe gestionar perfiles de cadetes.

**Criterios de Aceptación:**
- Campos:
  - Usuario asociado
  - Nivel de formación (1-4)
  - Especialidad
  - Nota promedio
  - Conteo de faltas leves
  - Conteo de faltas graves
  - Total de méritos
  - Total de deméritos
  - Observaciones
- Cálculo automático de puntaje total
- Estado académico basado en nota:
  - 90-100: Excelente
  - 80-89: Muy Bueno
  - 70-79: Bueno
  - 60-69: Regular
  - <60: Deficiente
- Relación con méritos y deméritos

#### RF-017: Gestión de Reglamentos
**Prioridad:** Alta
**Descripción:** El sistema debe gestionar reglamentos institucionales con PDF.

**Criterios de Aceptación:**
- Campos:
  - Categoría
  - Título
  - Código único
  - Resumen
  - Contenido completo (longText)
  - Archivo PDF
  - Fecha de publicación
  - Fecha de vigencia
  - Versión
  - Estado: Borrador, Publicado, Archivado
  - Tags (separados por comas)
  - Visualizaciones (contador)
  - Destacado (boolean)
- Relación con artículos (one-to-many)
- Solo reglamentos publicados son visibles públicamente
- Búsqueda pública por título, contenido, tags
- Descarga de PDF con validación de seguridad
- Rate limiting en descargas (10 por minuto)
- Cache de búsquedas (15 minutos)
- Contador de visualizaciones automático

#### RF-018: Categorías de Reglamentos
**Prioridad:** Media
**Descripción:** El sistema debe categorizar reglamentos.

**Criterios de Aceptación:**
- Campos:
  - Nombre
  - Descripción
  - Icono (Font Awesome)
  - Color
  - Orden
  - Activo
- Solo categorías activas visibles
- Ordenamiento personalizado

#### RF-019: Artículos de Reglamentos
**Prioridad:** Media
**Descripción:** El sistema debe gestionar artículos dentro de reglamentos.

**Criterios de Aceptación:**
- Campos:
  - Reglamento asociado
  - Número de artículo
  - Título
  - Contenido
  - Orden
- Ordenamiento por número de artículo
- Relación con reglamento

#### RF-020: Búsqueda Pública de Reglamentos
**Prioridad:** Alta
**Descripción:** El sistema debe permitir búsqueda pública de reglamentos sin autenticación.

**Criterios de Aceptación:**
- API REST pública en `/reglamento/api/search`
- Búsqueda en título, resumen, contenido, tags
- Solo reglamentos publicados
- Rate limiting (60 requests por minuto)
- Cache de resultados (15 minutos)
- Respuesta JSON con resultados relevantes
- Vista pública de reglamento completo
- Descarga de PDF con validación

### 3.4 Módulo de Soporte Técnico

#### RF-021: Sistema de Tickets
**Prioridad:** Alta
**Descripción:** El sistema debe gestionar tickets de soporte técnico.

**Criterios de Aceptación:**
- Creación de ticket:
  - Generación automática de número: TK-YYYY-NNNN
  - Título (requerido)
  - Descripción detallada (requerida)
  - Prioridad: Baja, Media, Alta
  - Categoría: Hardware, Software, Red, Acceso, Otro
  - Archivo adjunto (opcional, max 5MB)
  - Tipos permitidos: PDF, DOC, DOCX, JPG, PNG
  - Rol activo del usuario capturado
- Estados:
  - Abierto (inicial)
  - En Proceso
  - Resuelto
  - Cerrado
- Asignación a técnico/admin
- Respuesta de admin con comentarios
- Fechas automáticas de asignación y resolución
- Solo propietario puede editar si está abierto
- No se puede editar si está cerrado
- Validación de MIME en adjuntos

#### RF-022: Gestión de Tickets (Admin)
**Prioridad:** Alta
**Descripción:** Los administradores deben poder gestionar todos los tickets.

**Criterios de Aceptación:**
- Ver todos los tickets
- Filtrar por estado, prioridad, categoría
- Asignar ticket a técnico
- Responder con comentarios
- Cambiar estado
- Registrar tiempo de asignación
- Registrar tiempo de resolución
- Ordenar por urgencia (prioridad + fecha)

#### RF-023: Dashboard de Soporte
**Prioridad:** Media
**Descripción:** El sistema debe mostrar estadísticas de soporte.

**Criterios de Aceptación:**
- Métricas:
  - Total de tickets
  - Tickets abiertos
  - Tickets en proceso
  - Tickets de alta prioridad abiertos
  - Tickets sin asignar
  - Tickets vencidos (>3 días abiertos)
- Gráficos:
  - Tickets por categoría
  - Tickets por estado
- Lista de tickets urgentes (últimos 10)
- Solo accesible con permiso `soporte-admin-dashboard`

#### RF-024: Mis Tickets (Usuario)
**Prioridad:** Media
**Descripción:** Los usuarios deben ver solo sus propios tickets.

**Criterios de Aceptación:**
- Ver solo tickets creados por el usuario
- Filtrar por estado
- Ver respuestas de admin
- Editar solo si está abierto
- Eliminar solo si está abierto
- Crear nuevos tickets

### 3.5 Sistema de Autenticación y Permisos

#### RF-025: Autenticación de Usuarios
**Prioridad:** Alta
**Descripción:** El sistema debe autenticar usuarios con Laravel Fortify.

**Criterios de Aceptación:**
- Login con email y password
- Logout
- Registro de nuevos usuarios
- Recuperación de contraseña por email
- Two-factor authentication (opcional)
- Recovery codes para 2FA
- Bloqueo de cuenta tras múltiples intentos fallidos
- Sesión configurable (120 minutos por defecto)

#### RF-026: Sistema de Roles
**Prioridad:** Alta
**Descripción:** El sistema debe implementar roles con permisos granulares usando Spatie Permission.

**Criterios de Aceptación:**
- Roles del sistema:
  1. root (superadmin)
  2. Administrador
  3. Docente
  4. Estudiante
  5. Cadete
  6. Oficial
  7. Auxiliar
- Un usuario puede tener múltiples roles
- Usuario debe tener un rol activo seleccionado
- Permisos evaluados solo del rol activo
- Cambio de rol activo con `/setPerfil/{role_id}`
- Middleware `role:NombreRol` para rutas

#### RF-027: Permisos por Módulo
**Prioridad:** Alta
**Descripción:** El sistema debe implementar permisos granulares por módulo.

**Criterios de Aceptación:**
- Permisos de Soporte:
  - `soporte-admin-gestionar-tickets`
  - `soporte-admin-responder-tickets`
  - `soporte-admin-asignar-tickets`
  - `soporte-admin-dashboard`
  - `soporte-user-crear-tickets`
  - `soporte-user-ver-mis-tickets`
- Permisos Académicos:
  - `admin-admin-users`
  - `admin-admin-rol`
  - `admin-admin-estudiantes`
  - `admin-admin-docentes`
  - `docente-admin-notas`
  - `estudiante-admin-dashboard`
- Validación de permisos en controladores y vistas
- Solo se evalúan permisos del rol activo

#### RF-028: Auditoría de Usuarios
**Prioridad:** Media
**Descripción:** El sistema debe auditar acciones de usuarios.

**Criterios de Aceptación:**
- Campos en todos los modelos (BaseModel):
  - created_by (usuario que creó)
  - updated_by (usuario que actualizó)
  - deleted_by (usuario que eliminó)
- Auto-llenado en hooks de Eloquent
- Soft deletes en todos los modelos académicos
- Recuperación de registros eliminados

---

## 4. REQUERIMIENTOS NO FUNCIONALES

### 4.1 Rendimiento

#### RNF-001: Tiempo de Respuesta
- Las páginas deben cargar en menos de 3 segundos
- Las operaciones CRUD deben completarse en menos de 2 segundos
- Las búsquedas deben retornar resultados en menos de 1 segundo

#### RNF-002: Concurrencia
- El sistema debe soportar al menos 100 usuarios simultáneos
- Las operaciones deben ser thread-safe
- Uso de transacciones para operaciones críticas

#### RNF-003: Optimización
- Cache de búsquedas frecuentes (15 minutos)
- Lazy loading en componentes Livewire
- Paginación en listados (25 registros por defecto)
- Índices en campos de búsqueda frecuente

### 4.2 Seguridad

#### RNF-004: Autenticación
- Contraseñas hasheadas con bcrypt (12 rounds)
- Sesiones seguras con cookies encriptadas
- CSRF protection en todos los formularios
- Rate limiting en login (5 intentos por minuto)

#### RNF-005: Autorización
- Validación de permisos en cada request
- Middleware de autenticación en rutas protegidas
- Verificación de rol activo antes de evaluar permisos
- Tokens de API con Sanctum

#### RNF-006: Validación de Datos
- Validación en servidor de todos los inputs
- Sanitización de entradas de usuario
- Validación de MIME en archivos subidos
- Protección contra path traversal en descargas
- Rate limiting en APIs públicas

### 4.3 Usabilidad

#### RNF-007: Interfaz de Usuario
- Diseño responsive (mobile, tablet, desktop)
- UI consistente con Tailwind CSS
- Mensajes de error claros y descriptivos
- Confirmaciones en operaciones críticas (eliminar)
- Feedback visual en operaciones asíncronas

#### RNF-008: Accesibilidad
- Navegación con teclado
- Contraste de colores adecuado
- Textos alternativos en imágenes
- Formularios con labels descriptivos

### 4.4 Mantenibilidad

#### RNF-009: Código
- Seguir convenciones de Laravel
- Código comentado en secciones complejas
- Nombres descriptivos de variables y métodos
- Separación de lógica de negocio en modelos
- Controllers delgados, modelos gordos

#### RNF-010: Base de Datos
- Migraciones versionadas
- Seeders para datos de prueba
- Relaciones bien definidas
- Soft deletes en registros críticos
- Auditoría automática

### 4.5 Escalabilidad

#### RNF-011: Arquitectura
- Diseño modular
- Componentes reutilizables
- APIs RESTful
- Caché configurable
- Queue system para tareas pesadas

### 4.6 Disponibilidad

#### RNF-012: Uptime
- Disponibilidad del 99% en horario laboral
- Backups automáticos diarios de base de datos
- Logs de errores para diagnóstico
- Manejo de excepciones con mensajes amigables

### 4.7 Compatibilidad

#### RNF-013: Navegadores
- Chrome 90+
- Firefox 88+
- Edge 90+
- Safari 14+

#### RNF-014: Dispositivos
- Resoluciones desde 320px (mobile) hasta 2560px (4K)
- Touch-friendly en dispositivos móviles

---

## 5. MÓDULOS DEL SISTEMA

### 5.1 Módulo Académico

**Descripción:** Gestión completa del componente académico incluyendo estudiantes, docentes, asignaturas, matrículas y calificaciones.

**Componentes:**
- Estudiantes
- Docentes
- Oficiales
- Asignaturas
- Matrículas
- Períodos Académicos
- Programas de Formación
- Secciones
- Promociones
- Calificaciones
- Historial Académico

**Funcionalidades Principales:**
1. CRUD de estudiantes con auditoría
2. CRUD de docentes con generación de credenciales
3. Gestión de asignaturas con requisitos
4. Matriculación de estudiantes en programas
5. Registro de calificaciones (3 parciales + recuperación)
6. Cálculo automático de promedios
7. Índice académico ponderado
8. Importación/Exportación de notas en Excel
9. Generación de reportes PDF
10. Dashboards por rol (Admin, Docente, Estudiante)

**Usuarios con Acceso:**
- Administrador (total)
- Docente (calificaciones)
- Estudiante (consulta)

### 5.2 Módulo de Vehículos

**Descripción:** Administración del inventario de vehículos y registros de misiones.

**Componentes:**
- Vehículos
- Estados de Vehículos
- Registros de Misiones
- Cadetes de Servicio

**Funcionalidades Principales:**
1. Inventario completo de vehículos (20+ campos)
2. Estados: Operativo, En Mantenimiento, Fuera de Servicio, En Reparación
3. Registro de salidas y entradas
4. Cálculo automático de consumo y distancia
5. Control de mantenimiento
6. Alertas de documentos por vencer
7. Dashboard con estadísticas
8. Historial de misiones por vehículo

**Usuarios con Acceso:**
- Administrador (total)
- Oficial (gestión)
- Cadete (consulta)

### 5.3 Módulo de Faltas y Reglamentos

**Descripción:** Control disciplinario con faltas, méritos, deméritos y reglamentos institucionales.

**Componentes:**
- Faltas (Leves, Graves, Muy Graves)
- Méritos y Deméritos
- Perfiles de Cadetes
- Reglamentos
- Categorías de Reglamentos
- Artículos de Reglamentos

**Funcionalidades Principales:**
1. Catálogo de faltas con sanciones
2. Registro de méritos (puntos positivos)
3. Registro de deméritos (puntos negativos)
4. Cálculo de puntaje total por cadete
5. Gestión de reglamentos con PDF
6. Búsqueda pública de reglamentos
7. Descarga de PDFs con seguridad
8. Estadísticas de cadetes

**Usuarios con Acceso:**
- Administrador (total)
- Oficial (registro de faltas)
- Cadete (consulta propia)
- Público (reglamentos)

### 5.4 Módulo de Soporte Técnico

**Descripción:** Sistema de tickets de soporte con seguimiento y asignación.

**Componentes:**
- Tickets de Soporte
- Dashboard de Soporte

**Funcionalidades Principales:**
1. Creación de tickets con adjuntos
2. Numeración automática (TK-YYYY-NNNN)
3. Priorización (Baja, Media, Alta)
4. Categorización (Hardware, Software, Red, Acceso, Otro)
5. Estados (Abierto, En Proceso, Resuelto, Cerrado)
6. Asignación a técnicos
7. Respuestas con comentarios
8. Dashboard con métricas
9. Alertas de tickets vencidos
10. Mis tickets (vista usuario)

**Usuarios con Acceso:**
- Administrador (total)
- Usuarios autenticados (crear y ver propios)

### 5.5 Módulo de Administración

**Descripción:** Gestión de usuarios, roles y permisos.

**Componentes:**
- Usuarios
- Roles
- Permisos

**Funcionalidades Principales:**
1. CRUD de usuarios
2. Asignación de roles múltiples
3. Selección de rol activo
4. Gestión de permisos granulares
5. Perfil de usuario con foto
6. Two-factor authentication

**Usuarios con Acceso:**
- Administrador
- root

---

## 6. MODELOS DE DATOS

### 6.1 Modelo: User

**Tabla:** `users`
**Descripción:** Usuarios del sistema con autenticación

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| name | varchar(255) | Sí | No | Nombre completo |
| email | varchar(255) | Sí | Sí | Email (login) |
| password | varchar(255) | Sí | No | Password hasheado |
| identidad | varchar(20) | No | Sí | DNI |
| sexo | enum | No | No | M/F |
| año_policial | int | No | No | Año de ingreso policial |
| rango_policial | varchar(100) | No | No | Rango |
| fecha_ingreso | date | No | No | Fecha de ingreso |
| fecha_nacimiento | date | No | No | Fecha de nacimiento |
| telefono | varchar(20) | No | No | Teléfono |
| direccion | text | No | No | Dirección |
| contacto_emergencia | varchar(255) | No | No | Contacto de emergencia |
| telefono_emergencia | varchar(20) | No | No | Teléfono de emergencia |
| estado_usuario | enum | No | No | Activo/Inactivo/Suspendido/Retirado |
| active_role_id | bigint | No | No | FK a roles (rol activo) |
| generated_password | varchar(255) | No | No | Password generado (sin hashear) |
| profile_photo_path | varchar(2048) | No | No | Ruta de foto |
| two_factor_secret | text | No | No | Secreto 2FA |
| two_factor_recovery_codes | text | No | No | Códigos de recuperación |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `hasOne(Estudiante)`
- `hasOne(Docente)`
- `hasOne(PerfilCadete)`
- `hasMany(MeritoDemerito)` como receptor
- `hasMany(MeritoDemerito)` como otorgador
- `hasMany(TicketSoporte)` como creador
- `hasMany(TicketSoporte)` como asignado
- `belongsToMany(Role)` - Spatie Permission

### 6.2 Modelo: Estudiante

**Tabla:** `estudiantes`
**Descripción:** Estudiantes de la institución

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| codigo | varchar(20) | Sí | Sí | Código de estudiante |
| dni | varchar(20) | Sí | Sí | DNI |
| nombre | varchar(100) | Sí | No | Nombre |
| apellido | varchar(100) | Sí | No | Apellido |
| sexo | enum | Sí | No | M/F |
| fecha_nacimiento | date | Sí | No | Fecha de nacimiento |
| telefono | varchar(20) | No | No | Teléfono |
| correo | varchar(100) | No | Sí | Email |
| residencia | varchar(200) | No | No | Residencia |
| direccion | text | No | No | Dirección completa |
| fecha_ingreso | date | No | No | Fecha de ingreso |
| user_id | bigint | No | Sí | FK a users |
| instituto_id | bigint | Sí | No | FK a instituto |
| created_by | bigint | No | No | Usuario que creó |
| updated_by | bigint | No | No | Usuario que actualizó |
| deleted_by | bigint | No | No | Usuario que eliminó |
| deleted_at | timestamp | No | No | Soft delete |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(User)`
- `belongsTo(Instituto)`
- `hasOne(Matricula)`
- `hasMany(AsignaturaEstudiante)`
- `hasMany(Nota)`
- `belongsToMany(Asignatura)`
- `belongsToMany(Periodo)`
- `belongsToMany(Seccion)`

### 6.3 Modelo: Docente

**Tabla:** `docentes`
**Descripción:** Docentes de la institución

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| codigo | varchar(20) | Sí | Sí | Código de docente |
| dni | varchar(20) | Sí | Sí | DNI |
| primer_nombre | varchar(50) | Sí | No | Primer nombre |
| segundo_nombre | varchar(50) | No | No | Segundo nombre |
| primer_apellido | varchar(50) | Sí | No | Primer apellido |
| segundo_apellido | varchar(50) | No | No | Segundo apellido |
| nivel_academico | varchar(100) | No | No | Nivel académico |
| especialidad | varchar(150) | No | No | Especialidad |
| grado_academico | varchar(100) | No | No | Grado académico |
| años_experiencia | int | No | No | Años de experiencia |
| especialidad_experiencia | varchar(150) | No | No | Especialidad profesional |
| fecha_contratacion | date | No | No | Fecha de contratación |
| tipo_contrato | varchar(50) | No | No | Tipo de contrato |
| salario | decimal(10,2) | No | No | Salario |
| banco | varchar(100) | No | No | Banco |
| numero_cuenta | varchar(50) | No | No | Número de cuenta |
| tipo_cuenta | varchar(50) | No | No | Tipo de cuenta |
| departamento | varchar(100) | No | No | Departamento |
| facultad | varchar(100) | No | No | Facultad |
| coordinador | boolean | No | No | Es coordinador |
| foto_perfil | varchar(255) | No | No | Ruta de foto |
| hoja_vida_pdf | varchar(255) | No | No | Ruta de CV |
| user_id | bigint | No | Sí | FK a users |
| programa_formacion_id | bigint | No | No | FK a programas |
| created_by | bigint | No | No | Usuario que creó |
| updated_by | bigint | No | No | Usuario que actualizó |
| deleted_by | bigint | No | No | Usuario que eliminó |
| deleted_at | timestamp | No | No | Soft delete |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(User)`
- `belongsTo(ProgramaFormacion)`
- `hasMany(AsignaturaDocente)`
- `belongsToMany(Asignatura)`

### 6.4 Modelo: Asignatura

**Tabla:** `asignaturas`
**Descripción:** Asignaturas del currículo

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| codigo | varchar(20) | Sí | Sí | Código de asignatura |
| nombre | varchar(200) | Sí | No | Nombre |
| descripcion | text | No | No | Descripción |
| creditos | int | Sí | No | Créditos |
| horas_teoricas | int | No | No | Horas teóricas |
| horas_practicas | int | No | No | Horas prácticas |
| programa_formacion_id | bigint | Sí | No | FK a programas |
| estado | boolean | No | No | Activo/Inactivo |
| created_by | bigint | No | No | Usuario que creó |
| updated_by | bigint | No | No | Usuario que actualizó |
| deleted_by | bigint | No | No | Usuario que eliminó |
| deleted_at | timestamp | No | No | Soft delete |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(ProgramaFormacion)`
- `belongsToMany(Asignatura)` - Requisitos (reflexiva)
- `hasMany(AsignaturaDocente)`
- `hasMany(AsignaturaEstudiante)`
- `hasMany(Nota)`
- `belongsToMany(Docente)`
- `belongsToMany(Estudiante)`
- `belongsToMany(Periodo)`
- `belongsToMany(Seccion)`

### 6.5 Modelo: Matricula

**Tabla:** `matriculas`
**Descripción:** Matrículas de estudiantes

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| fecha_matricula | date | Sí | No | Fecha de matrícula |
| estado | enum | Sí | No | Activa/Suspendida/Cancelada/Graduado |
| motivo_estado | text | No | No | Motivo del estado |
| observacion_estado | text | No | No | Observaciones |
| programa_formacion_id | bigint | Sí | No | FK a programas |
| estudiante_id | bigint | Sí | No | FK a estudiantes |
| instituto_id | bigint | Sí | No | FK a instituto |
| created_by | bigint | No | No | Usuario que creó |
| updated_by | bigint | No | No | Usuario que actualizó |
| deleted_by | bigint | No | No | Usuario que eliminó |
| deleted_at | timestamp | No | No | Soft delete |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(ProgramaFormacion)`
- `belongsTo(Estudiante)`
- `belongsTo(Instituto)`
- `hasMany(AsignaturaEstudiante)`
- `hasMany(Promocion)`

### 6.6 Modelo: Nota

**Tabla:** `notas`
**Descripción:** Calificaciones de estudiantes

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| primerparcial | decimal(5,2) | No | No | Primer parcial (0-100) |
| segundoparcial | decimal(5,2) | No | No | Segundo parcial (0-100) |
| tercerparcial | decimal(5,2) | No | No | Tercer parcial (0-100) |
| asistencia | decimal(5,2) | No | No | Asistencia (0-100) |
| recuperacion | decimal(5,2) | No | No | Recuperación (0-100) |
| promedio | decimal(5,2) | No | No | Promedio calculado |
| asignatura_estudiante_id | bigint | Sí | No | FK a asignatura_estudiantes |
| asignatura_id | bigint | Sí | No | FK a asignaturas |
| estudiante_id | bigint | Sí | No | FK a estudiantes |
| periodo_id | bigint | Sí | No | FK a periodos |
| seccion_id | bigint | Sí | No | FK a secciones |
| created_by | bigint | No | No | Usuario que creó |
| updated_by | bigint | No | No | Usuario que actualizó |
| deleted_by | bigint | No | No | Usuario que eliminó |
| deleted_at | timestamp | No | No | Soft delete |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(AsignaturaEstudiante)`
- `belongsTo(Asignatura)`
- `belongsTo(Estudiante)`
- `belongsTo(Periodo)`
- `belongsTo(Seccion)`

### 6.7 Modelo: Vehiculo

**Tabla:** `vehiculos`
**Descripción:** Inventario de vehículos

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| Placa | varchar(20) | Sí | Sí | PK - Placa del vehículo |
| Marca | varchar(50) | No | No | Marca |
| Modelo | varchar(50) | No | No | Modelo |
| Tipo | varchar(50) | No | No | Tipo de vehículo |
| Ano | int | No | No | Año |
| Color | varchar(30) | No | No | Color |
| Motor | varchar(50) | No | No | Motor |
| Numerochasis | varchar(50) | No | Sí | Número de chasis |
| Registro | varchar(50) | No | No | Registro |
| Equipo | text | No | No | Equipo del vehículo |
| Responsable | varchar(100) | No | No | Responsable |
| Observacion | text | No | No | Observaciones |
| IdEstadoVehiculo | bigint | No | No | FK a estado_vehiculos |
| Consumo | decimal(8,2) | No | No | Consumo promedio |
| Kilometro | decimal(10,2) | No | No | Kilometraje |
| Fechaultimomantenimiento | date | No | No | Fecha último mantenimiento |
| Fechaproximomantenimiento | date | No | No | Fecha próximo mantenimiento |
| Numeroseguro | varchar(50) | No | No | Número de seguro |
| Vencimientoseguro | date | No | No | Vencimiento de seguro |
| Tarjetacirculacion | varchar(50) | No | No | Tarjeta de circulación |
| Vencimientotarjeta | date | No | No | Vencimiento de tarjeta |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(EstadoVehiculo)`
- `hasMany(RegistroVehiculo)`

**Scopes:**
- `porTipo($tipo)`
- `porMarca($marca)`
- `conResponsable()`
- `activos()`
- `operativos()`

### 6.8 Modelo: RegistroVehiculo

**Tabla:** `registros_vehiculo`
**Descripción:** Registros de misiones de vehículos

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| Placa | varchar(20) | Sí | No | FK a vehiculos |
| IdUsuario | bigint | Sí | No | FK a users (conductor) |
| FechaSalida | datetime | Sí | No | Fecha y hora de salida |
| FechaEntrada | datetime | No | No | Fecha y hora de entrada |
| KilometrajeInicial | decimal(10,2) | No | No | Kilometraje al salir |
| KilometrajeFinal | decimal(10,2) | No | No | Kilometraje al entrar |
| Destino | varchar(200) | No | No | Destino |
| MotivoMision | text | No | No | Motivo de la misión |
| CombustibleInicial | decimal(8,2) | No | No | Combustible al salir |
| CombustibleFinal | decimal(8,2) | No | No | Combustible al entrar |
| EstadoVehiculo | varchar(100) | No | No | Estado al regresar |
| Completado | boolean | No | No | Misión completada |
| Observaciones | text | No | No | Observaciones |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(Vehiculo, 'Placa', 'Placa')`
- `belongsTo(User, 'IdUsuario')`

**Scopes:**
- `entradas()` - Registros completados
- `salidas()` - Registros abiertos
- `porVehiculo($placa)`
- `entreFechas($inicio, $fin)`

**Métodos Estáticos:**
- `ultimoRegistroPorVehiculo($placa)`
- `vehiculoEnMision($placa)`

### 6.9 Modelo: MeritoDemerito

**Tabla:** `meritos_demeritos`
**Descripción:** Méritos y deméritos de cadetes

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| user_id | bigint | Sí | No | FK a users (quien recibe) |
| otorgado_por | bigint | Sí | No | FK a users (quien otorga) |
| tipo | enum | Sí | No | Merito/Demerito |
| titulo | varchar(200) | Sí | No | Título |
| descripcion | text | Sí | No | Descripción |
| fecha | date | Sí | No | Fecha |
| puntos | int | Sí | No | Puntos (1-10) |
| categoria | varchar(100) | No | No | Categoría |
| gravedad | enum | No | No | Leve/Moderada/Grave/Muy Grave |
| observaciones | text | No | No | Observaciones |
| activo | boolean | No | No | Activo/Inactivo |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(User, 'user_id')` - Receptor
- `belongsTo(User, 'otorgado_por')` - Otorgador

**Scopes:**
- `meritos()`
- `demeritos()`
- `activos()`
- `porGravedad($gravedad)`

**Métodos:**
- `isMerito()` - boolean
- `isDemerito()` - boolean
- `getColorAttribute()` - success/danger
- `getIconoAttribute()` - icono según tipo

### 6.10 Modelo: PerfilCadete

**Tabla:** `perfil_cadetes`
**Descripción:** Perfiles de cadetes

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| user_id | bigint | Sí | Sí | FK a users |
| nivel_formacion | int | No | No | Nivel (1-4) |
| especialidad | varchar(100) | No | No | Especialidad |
| nota_promedio | decimal(5,2) | No | No | Nota promedio |
| faltas_leves | int | No | No | Conteo de faltas leves |
| faltas_graves | int | No | No | Conteo de faltas graves |
| meritos | int | No | No | Total de méritos |
| demeritos | int | No | No | Total de deméritos |
| observaciones | text | No | No | Observaciones |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(User)`
- `hasMany(MeritoDemerito)` vía user_id

**Atributos Calculados:**
- `getPuntajeTotalAttribute()` - meritos - demeritos
- `getEstadoAcademicoAttribute()` - basado en nota_promedio

**Scopes:**
- `porNivel($nivel)`
- `activos()`

**Métodos:**
- `tieneFaltasGraves()` - boolean

### 6.11 Modelo: Reglamento

**Tabla:** `reglamentos`
**Descripción:** Reglamentos institucionales

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| categoria_id | bigint | Sí | No | FK a categorias_reglamento |
| titulo | varchar(255) | Sí | No | Título |
| codigo | varchar(50) | Sí | Sí | Código único |
| resumen | text | No | No | Resumen |
| contenido | longText | Sí | No | Contenido completo |
| archivo_pdf | varchar(255) | No | No | Ruta del PDF |
| fecha_publicacion | date | No | No | Fecha de publicación |
| fecha_vigencia | date | No | No | Fecha de vigencia |
| version | varchar(20) | No | No | Versión |
| estado | enum | Sí | No | Borrador/Publicado/Archivado |
| tags | varchar(500) | No | No | Tags separados por comas |
| visualizaciones | int | No | No | Contador de vistas |
| destacado | boolean | No | No | Es destacado |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(CategoriaReglamento)`
- `hasMany(ArticuloReglamento)`

**Scopes:**
- `publicado()`
- `destacado()`
- `buscar($termino)` - LIKE en título, contenido, tags

**Métodos:**
- `getTagsArrayAttribute()` - array de tags
- `tienePdf()` - boolean
- `getUrlPdfAttribute()` - URL completa del PDF

### 6.12 Modelo: TicketSoporte

**Tabla:** `tickets_soporte`
**Descripción:** Tickets de soporte técnico

**Campos:**
| Campo | Tipo | Requerido | Único | Descripción |
|-------|------|-----------|-------|-------------|
| id | bigint | Sí | Sí | ID autoincrementable |
| numero_ticket | varchar(20) | Sí | Sí | TK-YYYY-NNNN (generado) |
| usuario_id | bigint | Sí | No | FK a users (creador) |
| rol_id | bigint | Sí | No | FK a roles (rol activo) |
| titulo | varchar(255) | Sí | No | Título |
| descripcion | text | Sí | No | Descripción |
| prioridad | enum | Sí | No | baja/media/alta |
| categoria | enum | Sí | No | hardware/software/red/acceso/otro |
| estado | enum | Sí | No | abierto/en_proceso/resuelto/cerrado |
| asignado_a | bigint | No | No | FK a users (admin asignado) |
| respuesta_admin | text | No | No | Respuesta |
| archivo_adjunto | varchar(255) | No | No | Ruta del archivo |
| fecha_asignacion | datetime | No | No | Fecha de asignación |
| fecha_resolucion | datetime | No | No | Fecha de resolución |
| created_at | timestamp | Sí | No | Fecha de creación |
| updated_at | timestamp | Sí | No | Fecha de actualización |

**Relaciones:**
- `belongsTo(User, 'usuario_id')` - Creador
- `belongsTo(User, 'asignado_a')` - Admin asignado
- `belongsTo(Role, 'rol_id')` - Rol activo

**Scopes:**
- `porPrioridad($prioridad)`
- `porEstado($estado)`
- `abiertos()`
- `ordenadosPorUrgencia()`

**Atributos Calculados:**
- `getPrioridadTextoAttribute()`
- `getCategoriaTextoAttribute()`
- `getEstadoTextoAttribute()`
- `getPrioridadColorAttribute()`
- `getEstadoColorAttribute()`
- `getTiempoTranscurridoAttribute()`

**Boot:**
- Generación automática de `numero_ticket` al crear

---

## 7. CASOS DE USO

### 7.1 CU-001: Registrar Estudiante

**Actor:** Administrador
**Precondiciones:** Usuario autenticado con rol Administrador
**Flujo Principal:**
1. Admin accede a módulo de Estudiantes
2. Sistema muestra listado de estudiantes
3. Admin hace clic en "Crear Estudiante"
4. Sistema muestra formulario
5. Admin ingresa datos del estudiante
6. Admin asocia con usuario existente o crea nuevo usuario
7. Sistema valida datos (DNI único, código único)
8. Sistema guarda estudiante con auditoría
9. Sistema muestra mensaje de éxito
10. Sistema redirige a listado

**Flujos Alternativos:**
- 7a. DNI duplicado: Sistema muestra error y solicita corrección
- 7b. Código duplicado: Sistema genera nuevo código automáticamente

**Postcondiciones:** Estudiante registrado en base de datos con auditoría

### 7.2 CU-002: Registrar Calificaciones

**Actor:** Docente
**Precondiciones:**
- Usuario autenticado con rol Docente
- Docente asignado a asignatura
- Período académico activo

**Flujo Principal:**
1. Docente accede a módulo de Notas
2. Sistema muestra asignaturas asignadas al docente
3. Docente selecciona asignatura, sección, período
4. Sistema muestra listado de estudiantes matriculados
5. Docente ingresa calificaciones (parciales, asistencia)
6. Sistema valida rangos (0-100)
7. Sistema calcula promedio automáticamente
8. Docente guarda calificaciones
9. Sistema registra con auditoría
10. Sistema muestra mensaje de éxito

**Flujos Alternativos:**
- 6a. Valor fuera de rango: Sistema muestra error
- 8a. Importación masiva: Docente sube Excel, sistema valida y guarda

**Postcondiciones:** Calificaciones guardadas, promedio calculado

### 7.3 CU-003: Registrar Salida de Vehículo

**Actor:** Oficial/Cadete
**Precondiciones:**
- Usuario autenticado
- Vehículo operativo
- Vehículo sin misión activa

**Flujo Principal:**
1. Usuario accede a Registros de Vehículos
2. Sistema muestra formulario de salida
3. Usuario ingresa:
   - Placa del vehículo
   - Fecha y hora de salida
   - Kilometraje inicial
   - Combustible inicial
   - Destino
   - Motivo de la misión
4. Sistema valida que vehículo no tenga misión activa
5. Sistema registra salida (Completado = false)
6. Sistema muestra mensaje de éxito

**Flujos Alternativos:**
- 4a. Vehículo en misión: Sistema muestra error, no permite salida
- 4b. Vehículo no operativo: Sistema muestra advertencia

**Postcondiciones:** Registro de salida creado, vehículo en misión

### 7.4 CU-004: Registrar Entrada de Vehículo

**Actor:** Oficial/Cadete
**Precondiciones:**
- Usuario autenticado
- Vehículo con misión activa (salida registrada)

**Flujo Principal:**
1. Usuario accede a Registros de Vehículos
2. Sistema muestra misiones activas
3. Usuario selecciona misión a cerrar
4. Usuario ingresa:
   - Fecha y hora de entrada
   - Kilometraje final
   - Combustible final
   - Estado del vehículo
   - Observaciones
5. Sistema calcula:
   - Consumo = Combustible inicial - final
   - Distancia = Kilometraje final - inicial
6. Sistema actualiza registro (Completado = true)
7. Sistema muestra resumen con cálculos
8. Sistema guarda

**Flujos Alternativos:**
- 4a. Datos inconsistentes: Sistema muestra advertencia

**Postcondiciones:** Misión cerrada, consumo y distancia calculados

### 7.5 CU-005: Crear Ticket de Soporte

**Actor:** Usuario autenticado
**Precondiciones:**
- Usuario autenticado con cualquier rol
- Rol activo seleccionado

**Flujo Principal:**
1. Usuario accede a Soporte
2. Sistema muestra opción "Crear Ticket"
3. Usuario hace clic en crear
4. Sistema muestra formulario
5. Usuario ingresa:
   - Título
   - Descripción
   - Prioridad
   - Categoría
   - Archivo adjunto (opcional)
6. Sistema valida archivo (MIME, tamaño < 5MB)
7. Sistema genera número automático (TK-YYYY-NNNN)
8. Sistema captura rol activo del usuario
9. Sistema guarda ticket (estado = abierto)
10. Sistema muestra número de ticket

**Flujos Alternativos:**
- 6a. Archivo inválido: Sistema muestra error
- 6b. Archivo muy grande: Sistema muestra error

**Postcondiciones:** Ticket creado, visible para admin y usuario

### 7.6 CU-006: Asignar y Responder Ticket

**Actor:** Administrador
**Precondiciones:**
- Usuario con permiso `soporte-admin-gestionar-tickets`
- Ticket existente

**Flujo Principal:**
1. Admin accede a dashboard de soporte
2. Sistema muestra tickets pendientes
3. Admin selecciona ticket
4. Sistema muestra detalle
5. Admin se asigna el ticket
6. Sistema registra fecha de asignación
7. Sistema cambia estado a "En Proceso"
8. Admin ingresa respuesta
9. Admin cambia estado a "Resuelto"
10. Sistema registra fecha de resolución
11. Sistema notifica al usuario (opcional)

**Flujos Alternativos:**
- 9a. Requiere más información: Estado queda "En Proceso"

**Postcondiciones:** Ticket resuelto, tiempos registrados

### 7.7 CU-007: Registrar Demérito

**Actor:** Oficial
**Precondiciones:**
- Usuario con rol Oficial
- Cadete existente en el sistema

**Flujo Principal:**
1. Oficial accede a Gestión de Faltas
2. Sistema muestra opciones
3. Oficial selecciona "Crear Demérito"
4. Sistema muestra formulario
5. Oficial busca y selecciona cadete
6. Oficial selecciona falta del catálogo (opcional)
7. Oficial ingresa:
   - Título
   - Descripción
   - Fecha
   - Puntos (1-10)
   - Gravedad
   - Observaciones
8. Sistema valida datos
9. Sistema crea MeritoDemerito (tipo = Demerito)
10. Sistema actualiza PerfilCadete (demeritos, puntaje total)
11. Sistema muestra mensaje de éxito

**Flujos Alternativos:**
- 6a. Falta seleccionada: Puntos se llenan automáticamente según deméritos de la falta

**Postcondiciones:** Demérito registrado, perfil de cadete actualizado

### 7.8 CU-008: Buscar Reglamento (Público)

**Actor:** Usuario público (sin autenticación)
**Precondiciones:** Ninguna

**Flujo Principal:**
1. Usuario accede a `/reglamento`
2. Sistema muestra página de reglamentos
3. Usuario ingresa término de búsqueda
4. Sistema consulta API `/reglamento/api/search?q=termino`
5. Sistema busca en reglamentos publicados (título, contenido, tags)
6. Sistema retorna resultados en JSON
7. Sistema muestra resultados con resumen
8. Usuario hace clic en reglamento
9. Sistema muestra reglamento completo
10. Sistema incrementa contador de visualizaciones

**Flujos Alternativos:**
- 4a. Término muy corto: Sistema requiere mínimo 3 caracteres
- 6a. Sin resultados: Sistema muestra mensaje

**Postcondiciones:** Búsqueda realizada, resultados mostrados

### 7.9 CU-009: Descargar PDF de Reglamento

**Actor:** Usuario público o autenticado
**Precondiciones:**
- Reglamento publicado
- Reglamento tiene PDF

**Flujo Principal:**
1. Usuario visualiza reglamento
2. Usuario hace clic en "Descargar PDF"
3. Sistema valida path traversal
4. Sistema verifica que archivo existe
5. Sistema valida MIME type
6. Sistema aplica rate limiting (10 por minuto)
7. Sistema envía archivo para descarga
8. Navegador descarga PDF

**Flujos Alternativos:**
- 3a. Path inválido: Sistema retorna 404
- 4a. Archivo no existe: Sistema retorna 404
- 5a. MIME inválido: Sistema retorna error
- 6a. Rate limit excedido: Sistema retorna 429

**Postcondiciones:** PDF descargado

### 7.10 CU-010: Generar Reporte de Calificaciones PDF

**Actor:** Docente o Administrador
**Precondiciones:**
- Usuario autenticado
- Calificaciones registradas

**Flujo Principal:**
1. Usuario accede a Reportes
2. Sistema muestra opciones de reportes
3. Usuario selecciona "Cuadro de Notas" o "Boletas"
4. Usuario selecciona:
   - Asignatura
   - Docente
   - Sección
   - Período
5. Sistema consulta calificaciones
6. Sistema genera PDF con DomPDF
7. Sistema incluye:
   - Listado de estudiantes
   - Calificaciones por parcial
   - Promedios
   - Logos y encabezados
8. Sistema envía PDF al navegador
9. Usuario descarga o imprime

**Flujos Alternativos:**
- 5a. Sin calificaciones: Sistema muestra mensaje

**Postcondiciones:** PDF generado y descargado

---

## 8. INTERFACES DE USUARIO

### 8.1 Dashboard de Administrador

**Ruta:** `/dashboard`
**Permiso:** `estudiante-admin-dashboard`
**Componente:** `InicioAdmin` (Livewire)

**Elementos:**
- **Estadísticas Generales:**
  - Total de docentes (tarjeta)
  - Total de estudiantes (tarjeta)
  - Total de asignaturas (tarjeta)
  - Total de programas (tarjeta)
  - Total de matrículas activas (tarjeta)

- **Estudiantes Destacados:**
  - Lista de estudiantes con promedio > 84
  - Foto, nombre, código, promedio
  - Enlace a perfil

- **Matrículas Recientes:**
  - Tabla con últimas 10 matrículas
  - Buscador en tiempo real
  - Paginación

- **Gráficos:**
  - Estudiantes por programa (barra/pie)
  - Distribución por departamentos de Honduras (mapa/tabla)

- **Usuarios Activos:**
  - Lista de usuarios activos en últimos 5 minutos
  - Foto, nombre, rol activo

- **Historial de Estudiante:**
  - Buscador de estudiante
  - Tabla de asignaturas cursadas
  - Calificaciones por período
  - Índice académico ponderado

### 8.2 Dashboard de Docente

**Ruta:** `/principal` (redirige según rol)
**Componente:** `InicioDocente` (Livewire)

**Elementos:**
- **Mis Asignaturas:**
  - Lista de asignaturas asignadas
  - Sección, período
  - Enlace a calificaciones

- **Estadísticas:**
  - Total de estudiantes
  - Asignaturas activas
  - Calificaciones pendientes

- **Accesos Rápidos:**
  - Registrar calificaciones
  - Ver historial de notas
  - Descargar reportes

### 8.3 Dashboard de Estudiante

**Ruta:** `/principal` (redirige según rol)
**Componente:** `InicioEstudiante` (Livewire)

**Elementos:**
- **Mi Perfil:**
  - Foto
  - Nombre completo
  - Código de estudiante
  - Programa de formación

- **Mis Calificaciones:**
  - Asignaturas del período actual
  - Tabla con parciales y promedio
  - Enlace a historial completo

- **Mi Índice Académico:**
  - Índice ponderado actual
  - Gráfico de evolución (opcional)

- **Accesos Rápidos:**
  - Ver historial académico
  - Descargar boleta
  - Buscar reglamentos
  - Crear ticket de soporte

### 8.4 Listado de Estudiantes

**Ruta:** `/estudiante`
**Componente:** `Estudiants` (Livewire)

**Elementos:**
- **Barra de Acciones:**
  - Botón "Crear Estudiante"
  - Buscador en tiempo real

- **Tabla de Estudiantes:**
  - Columnas: Código, DNI, Nombre, Apellido, Sexo, Fecha Ingreso, Acciones
  - Ordenamiento por columna
  - Paginación (25 por página)

- **Acciones por Fila:**
  - Ver detalle (ícono ojo)
  - Editar (ícono lápiz)
  - Eliminar (ícono basura con confirmación)

- **Modal de Crear/Editar:**
  - Formulario con validación en tiempo real
  - Campos: todos los del modelo
  - Botones: Guardar, Cancelar

### 8.5 Registro de Calificaciones

**Ruta:** `/notas`
**Componente:** `Notas` (Livewire)

**Elementos:**
- **Filtros:**
  - Seleccionar asignatura (solo asignadas al docente)
  - Seleccionar sección
  - Seleccionar período

- **Tabla de Calificaciones:**
  - Columnas: Estudiante, 1er Parcial, 2do Parcial, 3er Parcial, Asistencia, Recuperación, Promedio
  - Inputs editables en cada celda
  - Validación en tiempo real (0-100)
  - Cálculo automático de promedio
  - Colores según rango (rojo < 60, amarillo 60-79, verde >= 80)

- **Acciones:**
  - Guardar todo (botón principal)
  - Importar desde Excel
  - Exportar formato vacío
  - Descargar PDF

### 8.6 Gestión de Vehículos

**Ruta:** `/anapo/vehiculos`
**Controlador:** `VehiculosController`

**Elementos:**
- **Barra de Acciones:**
  - Botón "Crear Vehículo"
  - Buscador (placa, marca, modelo)
  - Filtros: Tipo, Estado

- **Tarjetas de Vehículos:**
  - Diseño de tarjeta con foto (opcional)
  - Placa, Marca, Modelo, Año
  - Estado con color (Operativo: verde, En Mantenimiento: amarillo, etc.)
  - Responsable
  - Próximo mantenimiento (alerta si < 30 días)
  - Acciones: Ver, Editar, Eliminar

- **Dashboard de Vehículos:**
  - Total de vehículos
  - Vehículos operativos
  - Gráfico por tipo
  - Gráfico por estado
  - Lista de mantenimientos próximos
  - Lista de documentos por vencer

### 8.7 Registros de Misiones

**Ruta:** `/anapo/vehiculos/{vehiculo}`
**Vista:** Detalle de vehículo con registros

**Elementos:**
- **Detalle del Vehículo:**
  - Toda la información del vehículo
  - Estado actual
  - Documento vencimiento

- **Registro de Salida:**
  - Formulario si no hay misión activa
  - Campos: Fecha/Hora, Kilometraje Inicial, Combustible Inicial, Destino, Motivo

- **Registro de Entrada:**
  - Formulario si hay misión activa
  - Campos: Fecha/Hora, Kilometraje Final, Combustible Final, Estado, Observaciones
  - Muestra cálculos automáticos (Consumo, Distancia)

- **Historial de Misiones:**
  - Tabla con todas las misiones
  - Columnas: Fecha Salida, Fecha Entrada, Conductor, Destino, Consumo, Distancia
  - Filtrado por fechas

### 8.8 Catálogo de Faltas

**Ruta:** `/buscador-faltas` (público)
**Controlador:** `FaltasPublicasController`

**Elementos:**
- **Barra de Búsqueda:**
  - Input de búsqueda grande
  - Búsqueda en tiempo real con AJAX

- **Filtros:**
  - Tipo de falta (Leves, Graves, Muy Graves)
  - Rango de deméritos

- **Resultados:**
  - Tarjetas con:
    - Número de falta
    - Descripción
    - Sanción
    - Deméritos (badge con color según tipo)
  - Sin autenticación requerida

### 8.9 Perfil de Cadete

**Ruta:** `/faltas/cadete/{idCadete}`
**Controlador:** `FaltasController`

**Elementos:**
- **Información General:**
  - Foto del cadete
  - Nombre completo
  - Nivel de formación
  - Especialidad
  - Nota promedio

- **Puntaje:**
  - Total de méritos (verde)
  - Total de deméritos (rojo)
  - Puntaje total (verde si positivo, rojo si negativo)

- **Estado Académico:**
  - Badge con color según promedio

- **Historial de Méritos:**
  - Tabla con méritos recibidos
  - Fecha, Título, Puntos, Otorgado por

- **Historial de Deméritos:**
  - Tabla con deméritos recibidos
  - Fecha, Título, Puntos, Gravedad, Otorgado por

### 8.10 Reglamentos (Público)

**Ruta:** `/reglamento`
**Controlador:** `ReglamentoController`

**Elementos:**
- **Hero Section:**
  - Título grande
  - Descripción
  - Buscador prominente

- **Categorías:**
  - Tarjetas con categorías
  - Icono, nombre, descripción
  - Contador de reglamentos
  - Enlace a categoría

- **Reglamentos Destacados:**
  - Slider/Carrusel
  - Tarjetas con título, resumen, fecha
  - Enlace a detalle

- **Búsqueda:**
  - Resultados en tiempo real
  - Resaltado de términos coincidentes
  - Ordenamiento por relevancia

- **Detalle de Reglamento:**
  - Título completo
  - Código
  - Fecha de publicación y vigencia
  - Versión
  - Contenido completo con formato
  - Artículos (si tiene)
  - Botón "Descargar PDF"
  - Tags
  - Contador de visualizaciones

### 8.11 Tickets de Soporte

**Ruta:** `/soporte`
**Controlador:** `TicketSoporteController`

**Elementos:**
- **Barra de Acciones:**
  - Botón "Crear Ticket"
  - Filtros: Estado, Prioridad, Categoría

- **Listado de Tickets:**
  - Tarjetas o tabla
  - Número de ticket
  - Título
  - Estado (badge con color)
  - Prioridad (badge con color)
  - Categoría
  - Fecha de creación
  - Tiempo transcurrido
  - Asignado a (si tiene)

- **Detalle de Ticket:**
  - Toda la información del ticket
  - Descripción completa
  - Archivo adjunto (descarga)
  - Respuesta de admin (si tiene)
  - Botón "Editar" (solo si abierto y es propietario)

- **Modal de Crear Ticket:**
  - Título (input)
  - Descripción (textarea)
  - Prioridad (select)
  - Categoría (select)
  - Archivo adjunto (file upload)
  - Botones: Crear, Cancelar

### 8.12 Dashboard de Soporte (Admin)

**Ruta:** `/soporte/admin/dashboard`
**Permiso:** `soporte-admin-dashboard`

**Elementos:**
- **Métricas (Tarjetas):**
  - Total de tickets
  - Tickets abiertos
  - Tickets en proceso
  - Tickets de alta prioridad
  - Tickets sin asignar
  - Tickets vencidos (>3 días)

- **Gráficos:**
  - Tickets por categoría (pie)
  - Tickets por estado (barra)

- **Tickets Urgentes:**
  - Tabla con últimos 10 tickets urgentes
  - Número, Título, Prioridad, Estado, Tiempo
  - Enlace a detalle

- **Acciones Rápidas:**
  - Ver todos los tickets
  - Ver tickets sin asignar
  - Ver tickets vencidos

---

## 9. SEGURIDAD Y PERMISOS

### 9.1 Autenticación

**Implementación:** Laravel Fortify + Jetstream

**Características:**
- **Login estándar:** Email y password
- **Two-factor authentication:** Opcional con QR code
- **Recovery codes:** Para 2FA
- **Password reset:** Por email con token
- **Registro:** Con validación de email único
- **Sesiones:** Encriptadas, 120 minutos de duración
- **Rate limiting:** 5 intentos por minuto en login
- **CSRF Protection:** En todos los formularios Blade

**Hasheado de Passwords:**
- Algoritmo: bcrypt
- Rounds: 12
- Auto-hash en creación y actualización

### 9.2 Autorización

**Implementación:** Spatie/Laravel-Permission

**Características:**
- **Roles múltiples:** Un usuario puede tener varios roles
- **Rol activo:** Usuario selecciona cuál rol usar (`active_role_id`)
- **Permisos granulares:** Por módulo y acción
- **Middleware:** `role:NombreRol` en rutas
- **Evaluación:** Solo permisos del rol activo se evalúan

**Roles del Sistema:**
1. **root** - Acceso absoluto
2. **Administrador** - Gestión académica y administrativa
3. **Docente** - Calificaciones y asignaturas
4. **Estudiante** - Consulta académica
5. **Cadete** - Estudiante + perfil militar
6. **Oficial** - Gestión disciplinaria y vehículos
7. **Auxiliar** - Funciones limitadas

**Permisos por Módulo:**

**Soporte:**
- `soporte-admin-gestionar-tickets`
- `soporte-admin-responder-tickets`
- `soporte-admin-asignar-tickets`
- `soporte-admin-dashboard`
- `soporte-user-crear-tickets`
- `soporte-user-ver-mis-tickets`

**Académico:**
- `admin-admin-users`
- `admin-admin-rol`
- `admin-admin-estudiantes`
- `admin-admin-docentes`
- `admin-admin-asignaturas`
- `docente-admin-notas`
- `docente-admin-historial-notas`
- `estudiante-admin-dashboard`
- `estudiante-admin-notas` (solo lectura)

**Implementación en Código:**
```php
// En controlador
public function __construct()
{
    $this->middleware('auth');
    $this->middleware('role:Administrador|Oficial');
}

// En vista Blade
@can('soporte-admin-dashboard')
    <a href="/soporte/admin/dashboard">Dashboard</a>
@endcan

// En código
if (auth()->user()->activeRole->hasPermissionTo('soporte-admin-gestionar-tickets')) {
    // Permitir acción
}
```

### 9.3 Auditoría

**Implementación:** BaseModel con traits

**Campos de Auditoría:**
- `created_by` - ID del usuario que creó
- `updated_by` - ID del usuario que actualizó
- `deleted_by` - ID del usuario que eliminó (soft delete)
- `created_at` - Timestamp de creación
- `updated_at` - Timestamp de última actualización
- `deleted_at` - Timestamp de eliminación (soft delete)

**Auto-llenado:**
```php
// En BaseModel boot()
static::creating(function ($model) {
    $model->created_by = auth()->id();
});

static::updating(function ($model) {
    $model->updated_by = auth()->id();
});

static::deleting(function ($model) {
    if (in_array(SoftDeletes::class, class_uses($model))) {
        $model->deleted_by = auth()->id();
        $model->save();
    }
});
```

### 9.4 Validación de Datos

**Servidor-Side Validation:**
- Todos los formularios validan en servidor
- Laravel Request Validation en controladores
- Livewire Validation en componentes

**Ejemplos:**
```php
// En controlador
$validated = $request->validate([
    'titulo' => 'required|string|max:255',
    'descripcion' => 'required|string',
    'prioridad' => 'required|in:baja,media,alta',
    'archivo_adjunto' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
]);

// En Livewire
protected $rules = [
    'nota.primerparcial' => 'nullable|numeric|min:0|max:100',
    'nota.segundoparcial' => 'nullable|numeric|min:0|max:100',
];
```

**Sanitización:**
- Trim automático de strings
- Conversión de tipos
- Escape de HTML en outputs (Blade automático)

### 9.5 Protección de Archivos

**Uploads:**
- **Validación de MIME:** `mimes:pdf,doc,docx,jpg,png`
- **Límite de tamaño:** Configurable por tipo (5-10MB)
- **Nombres únicos:** Hash o timestamp
- **Storage:** `storage/app/` con symlink público

**Downloads:**
- **Path Traversal Protection:**
```php
// En ReglamentoController
$archivo = basename($reglamento->archivo_pdf); // Evita ../
$path = storage_path("app/public/{$archivo}");

if (!file_exists($path) || !is_file($path)) {
    abort(404);
}

$mimeType = mime_content_type($path);
if ($mimeType !== 'application/pdf') {
    abort(403, 'Tipo de archivo no permitido');
}
```

### 9.6 Rate Limiting

**Implementación:** Laravel Throttle Middleware

**Configuración:**
- **Login:** 5 intentos por minuto
- **API pública de búsqueda:** 60 requests por minuto
- **Descargas de PDF:** 10 por minuto
- **Creación de tickets:** 10 por hora

**Ejemplo:**
```php
// En routes/web.php
Route::get('/reglamento/api/search', [ReglamentoController::class, 'apiSearch'])
    ->middleware('throttle:60,1'); // 60 requests por minuto

Route::get('/reglamento/{reglamento}/pdf', [ReglamentoController::class, 'descargarPdf'])
    ->middleware('throttle:10,1'); // 10 por minuto
```

### 9.7 Tokens de API

**Implementación:** Laravel Sanctum

**Características:**
- Tokens personales para usuarios
- Revocación de tokens
- Múltiples tokens por usuario
- Scopes (opcional)

**Ruta Protegida:**
```php
// En routes/api.php
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
```

### 9.8 Cookies y Sesiones

**Configuración:**
- **Driver de sesión:** Database
- **Lifetime:** 120 minutos
- **Encrypt:** true
- **HTTP Only:** true
- **Secure:** true en producción
- **Same Site:** Lax

**CSRF:**
- Token incluido en todas las vistas Blade
- Validación automática en POST, PUT, DELETE
- Excepción: API routes con Sanctum

---

## 10. INTEGRACIONES

### 10.1 DomPDF

**Propósito:** Generación de reportes en PDF

**Uso:**
- Cuadro de notas por asignatura
- Boletas de calificaciones
- Historial académico
- Reglamentos (generación dinámica, opcional)

**Implementación:**
```php
use Barryvdh\DomPDF\Facade\Pdf;

$pdf = Pdf::loadView('reportes.cuadro-notas', compact('estudiantes', 'asignatura'));
return $pdf->download('cuadro-notas.pdf');
```

**Configuración:**
- Tamaño: A4, Letter
- Orientación: Portrait, Landscape (según reporte)
- Márgenes personalizables
- Soporte para HTML/CSS
- Imágenes (logos institucionales)

### 10.2 Maatwebsite Excel

**Propósito:** Importación y exportación de datos en Excel

**Uso:**
- **Importación:** Calificaciones masivas desde plantilla Excel
- **Exportación:** Formato de notas vacío, reportes académicos

**Implementación:**

**Exportación:**
```php
use App\Exports\FormatoNotasExport;
use Maatwebsite\Excel\Facades\Excel;

return Excel::download(new FormatoNotasExport($estudiantes), 'formato-notas.xlsx');
```

**Importación:**
```php
use App\Imports\ActualizarNotas;
use Maatwebsite\Excel\Facades\Excel;

Excel::import(new ActualizarNotas, $request->file('archivo'));
```

**Características:**
- Validación de filas
- Manejo de errores por fila
- Actualización masiva de registros
- Formatos: XLSX, XLS, CSV

### 10.3 Livewire

**Propósito:** Componentes dinámicos sin JavaScript pesado

**Características:**
- Reactivity automática
- Paginación integrada
- Validación en tiempo real
- File uploads
- Modales dinámicos
- Polling (auto-refresh)

**Componentes Principales:**
- `Estudiants` - Gestión de estudiantes
- `Docentes` - Gestión de docentes
- `Notas` - Registro de calificaciones
- `HistorialNotas` - Vista de historial
- `InicioAdmin` - Dashboard principal
- Todos los componentes académicos

**Patrones Usados:**
- `WithPagination`
- `WithFileUploads`
- Lazy loading
- Wire:model con debounce
- Wire:loading states

### 10.4 Tailwind CSS + Flowbite

**Propósito:** Framework CSS utilitario con componentes

**Características:**
- Utility-first CSS
- Responsive por defecto
- Dark mode (opcional)
- Componentes pre-diseñados (Flowbite):
  - Modales
  - Dropdowns
  - Alerts
  - Buttons
  - Forms
  - Tables
  - Cards

**Customización:**
```javascript
// tailwind.config.js
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./node_modules/flowbite/**/*.js"
    ],
    theme: {
        extend: {
            colors: {
                primary: {...},
                secondary: {...}
            }
        }
    },
    plugins: [
        require('flowbite/plugin')
    ]
}
```

### 10.5 ApexCharts

**Propósito:** Gráficos interactivos

**Uso:**
- Dashboard: Estudiantes por programa
- Dashboard: Distribución por departamento
- Dashboard de vehículos: Distribución por tipo/estado
- Dashboard de soporte: Tickets por categoría/estado

**Tipos de Gráficos:**
- Barra
- Pie/Donut
- Línea
- Área

**Implementación:**
```javascript
var options = {
    chart: { type: 'pie' },
    series: [44, 55, 13, 43, 22],
    labels: ['Programa A', 'Programa B', ...]
};
var chart = new ApexCharts(document.querySelector("#chart"), options);
chart.render();
```

### 10.6 AOS (Animate On Scroll)

**Propósito:** Animaciones al hacer scroll

**Uso:**
- Página pública de reglamentos
- Landing pages
- Presentación de información

**Implementación:**
```html
<div data-aos="fade-up" data-aos-duration="1000">
    Contenido animado
</div>

<script>
    AOS.init();
</script>
```

---

## 11. REPORTES Y ESTADÍSTICAS

### 11.1 Reportes Académicos

#### Cuadro de Notas
**Ruta:** `/cuadro/pdf/{codigo_asignatura}/{codigo_docente}/{seccion_id}/{periodo_id}`
**Formato:** PDF
**Contenido:**
- Encabezado institucional
- Asignatura, docente, sección, período
- Tabla con estudiantes y calificaciones
- Columnas: Código, Nombre, Parcial 1, Parcial 2, Parcial 3, Asistencia, Recuperación, Promedio
- Promedios por parcial
- Firma del docente

#### Boletas de Calificaciones
**Ruta:** `/boletas/pdf/{codigo_asignatura}/{codigo_docente}/{seccion_id}/{periodo_id}`
**Formato:** PDF (una por estudiante)
**Contenido:**
- Datos del estudiante
- Programa de formación
- Período académico
- Asignatura y docente
- Calificaciones detalladas
- Promedio final
- Observaciones

#### Historial Académico
**Ruta:** `/descargar-historial/{matriculaId}`
**Formato:** PDF
**Contenido:**
- Datos del estudiante
- Foto institucional
- Programa de formación
- Tabla de asignaturas por período
- Calificaciones y créditos
- Índice académico por período
- Índice académico acumulado
- Total de créditos aprobados/cursados

### 11.2 Estadísticas del Dashboard Admin

**Métricas:**
- Total de docentes
- Total de estudiantes (por sexo)
- Total de asignaturas
- Total de programas
- Total de promociones
- Matrículas activas

**Listas:**
- Estudiantes destacados (promedio > 84)
- Matrículas recientes (últimas 10)
- Usuarios activos (últimos 5 minutos)

**Gráficos:**
- Estudiantes por programa de formación
- Distribución por departamentos de Honduras

**Búsquedas:**
- Buscador de matrículas con filtro en tiempo real
- Historial de estudiante por código

### 11.3 Estadísticas de Vehículos

**Métricas:**
- Total de vehículos
- Vehículos operativos
- Vehículos en mantenimiento
- Vehículos fuera de servicio
- Vehículos en misión activa

**Gráficos:**
- Distribución por tipo de vehículo
- Distribución por estado
- Consumo promedio por vehículo

**Alertas:**
- Mantenimientos próximos (< 30 días)
- Documentos por vencer (< 30 días)
- Vehículos con kilometraje alto

**Reportes:**
- Historial de misiones por vehículo
- Consumo total por período
- Vehículos más utilizados

### 11.4 Estadísticas de Soporte

**Métricas:**
- Total de tickets
- Tickets abiertos
- Tickets en proceso
- Tickets resueltos
- Tickets cerrados
- Tickets de alta prioridad
- Tickets sin asignar
- Tickets vencidos (>3 días abiertos)

**Gráficos:**
- Tickets por categoría
- Tickets por estado
- Tickets por prioridad
- Tendencia temporal

**Tiempos:**
- Tiempo promedio de respuesta
- Tiempo promedio de resolución
- Tickets urgentes (últimos 10)

**Eficiencia:**
- Tasa de resolución
- SLA compliance
- Tickets por técnico

### 11.5 Estadísticas de Faltas

**Métricas:**
- Total de faltas registradas
- Faltas leves, graves, muy graves
- Promedio de deméritos

**Por Cadete:**
- Total de méritos
- Total de deméritos
- Puntaje total
- Historial de méritos/deméritos
- Clasificación académica

**Reportes:**
- Cadetes con más deméritos
- Cadetes destacados (más méritos)
- Faltas más frecuentes
- Oficiales más activos en registro

### 11.6 Estadísticas de Reglamentos

**Métricas:**
- Total de reglamentos
- Reglamentos por categoría
- Reglamentos publicados
- Reglamentos destacados

**Interacción:**
- Reglamentos más vistos
- Descargas de PDF
- Búsquedas más frecuentes

---

## 12. REQUISITOS TÉCNICOS

### 12.1 Servidor Web

**Desarrollo:**
- **XAMPP** 8.2.12+ (Windows)
- **WAMP** 3.3.0+ (Windows)
- **MAMP** 6.7+ (macOS/Windows)
- **Laravel Herd** (macOS - recomendado)
- **Servidor integrado:** `php artisan serve`

**Producción:**
- **Apache** 2.4+ con mod_rewrite
- **Nginx** 1.20+ con PHP-FPM
- **LiteSpeed** 6.0+

### 12.2 PHP

**Versión:** 8.2.0 o superior (8.3 recomendado)

**Extensiones Requeridas:**
- php-openssl
- php-pdo
- php-mbstring
- php-tokenizer
- php-xml
- php-ctype
- php-json
- php-bcmath
- php-zip
- php-gd
- php-curl
- php-mysql (o php-pgsql)
- php-fileinfo

**Configuración php.ini:**
```ini
memory_limit = 256M
upload_max_filesize = 10M
post_max_size = 12M
max_execution_time = 60
```

### 12.3 Base de Datos

**MySQL:**
- Versión: 8.0 o superior
- Charset: utf8mb4
- Collation: utf8mb4_unicode_ci
- InnoDB como motor
- Modo estricto habilitado

**MariaDB:**
- Versión: 10.6 o superior
- Mismas configuraciones que MySQL

**Configuración:**
```sql
[mysqld]
default-storage-engine=InnoDB
innodb_file_per_table=1
character-set-server=utf8mb4
collation-server=utf8mb4_unicode_ci
```

### 12.4 Composer

**Versión:** 2.5.0 o superior
**Instalación:** Global
**Uso:** Gestión de dependencias PHP

**Dependencias Principales:**
```json
{
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "laravel/jetstream": "^5.3",
    "laravel/sanctum": "^4.0",
    "livewire/livewire": "^3.0",
    "spatie/laravel-permission": "^6.16",
    "barryvdh/laravel-dompdf": "^3.1",
    "maatwebsite/excel": "^3.1"
}
```

### 12.5 Node.js y NPM

**Node.js:** 18.0+ (20.x LTS recomendado)
**NPM:** 9.0+ (incluido con Node.js)

**Dependencias Frontend:**
```json
{
    "vite": "^6.0.11",
    "tailwindcss": "^3.4.0",
    "axios": "^1.7.4",
    "flowbite": "^3.1.2",
    "apexcharts": "^3.54.1",
    "aos": "^2.3.4"
}
```

### 12.6 Vite

**Versión:** 6.0.11+
**Propósito:** Bundler para assets frontend
**Comandos:**
- `npm run dev` - Desarrollo con HMR
- `npm run build` - Producción optimizada

**Configuración:**
```javascript
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
```

### 12.7 Storage

**Desarrollo:**
- Storage local: `storage/app/`
- Public symlink: `php artisan storage:link`

**Producción:**
- Storage local o S3-compatible
- Configuración en `.env`:
```env
FILESYSTEM_DISK=local
# o
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=...
```

**Carpetas:**
- `storage/app/docentesFotos/` - Fotos de docentes
- `storage/app/docentesHojasVida/` - CVs de docentes
- `storage/app/tickets/` - Adjuntos de tickets
- `storage/app/public/` - Archivos públicos (reglamentos)

### 12.8 Email (Opcional)

**Desarrollo:**
- Mailer: log (guarda en `storage/logs/laravel.log`)

**Producción:**
- SMTP (Gmail, SendGrid, Mailgun, etc.)
- Configuración en `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@anapo.edu"
MAIL_FROM_NAME="${APP_NAME}"
```

### 12.9 Cache

**Drivers Soportados:**
- file (desarrollo)
- database (recomendado)
- redis (producción)
- memcached

**Configuración:**
```env
CACHE_STORE=database
CACHE_PREFIX=anapo_
```

**Uso:**
- Cache de búsquedas (reglamentos): 15 minutos
- Cache de configuración: `php artisan config:cache`
- Cache de rutas: `php artisan route:cache`
- Cache de vistas: `php artisan view:cache`

### 12.10 Queue (Opcional)

**Drivers:**
- sync (desarrollo)
- database (producción)
- redis (producción avanzada)

**Uso:**
- Envío de emails
- Generación de PDFs pesados
- Importación masiva de datos

**Comandos:**
```bash
php artisan queue:work
php artisan queue:listen
php artisan queue:restart
```

### 12.11 Logs

**Configuración:**
```env
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=debug
```

**Canales:**
- single - Un solo archivo `laravel.log`
- daily - Archivos por día
- stack - Múltiples canales

**Ubicación:** `storage/logs/laravel.log`

**Debug público:** `/debug/logs` (solo en desarrollo)

### 12.12 Navegadores Soportados

**Desktop:**
- Chrome 90+
- Firefox 88+
- Edge 90+
- Safari 14+

**Mobile:**
- Chrome Mobile 90+
- Safari iOS 14+
- Samsung Internet 14+

**Resoluciones:**
- Mínima: 320px (mobile)
- Óptima: 1920px (desktop)
- Máxima: 2560px (4K)

### 12.13 Seguridad del Servidor

**Producción:**
- HTTPS obligatorio
- Firewall configurado
- Puertos no estándar cerrados
- Backups automáticos diarios
- Logs de acceso habilitados
- Fail2ban o similar (anti-brute force)

**Permisos de Carpetas:**
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

### 12.14 Variables de Entorno (.env)

**Esenciales:**
```env
APP_NAME=ANAPO
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://anapo.edu

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saauanapo
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@anapo.edu
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
```

---

## 📅 INFORMACIÓN DEL DOCUMENTO

**Fecha de Creación:** 22 de Octubre de 2025
**Versión:** 1.0
**Proyecto:** ANAPO - Sistema Académico y de Gestión Integral
**Framework:** Laravel 12.x
**Base de Datos:** MySQL 8.0+ / MariaDB 10.6+
**Estado:** Documento Completo

---

## 📝 NOTAS FINALES

Este documento describe de manera exhaustiva todos los requerimientos funcionales, no funcionales, técnicos y de arquitectura del Sistema ANAPO. Incluye:

✅ 28 Requerimientos Funcionales detallados
✅ 14 Requerimientos No Funcionales
✅ 5 Módulos principales con todas sus funcionalidades
✅ 12 Modelos de datos con campos completos y relaciones
✅ 10 Casos de Uso documentados paso a paso
✅ 12 Interfaces de Usuario descritas en detalle
✅ Sistema completo de Seguridad y Permisos
✅ 6 Integraciones con librerías externas
✅ 6 Tipos de Reportes y Estadísticas
✅ 14 Requisitos Técnicos de infraestructura

Este documento sirve como referencia completa para:
- Desarrollo de nuevas funcionalidades
- Mantenimiento del sistema
- Onboarding de nuevos desarrolladores
- Documentación para stakeholders
- Base para testing y QA
- Guía de despliegue en producción

---

**FIN DEL DOCUMENTO**
