# 🚀 REQUISITOS E INSTALACIÓN - PROYECTO ANAPO

## 📋 **REQUISITOS DEL SISTEMA**

### 💻 **Requisitos Mínimos de Hardware**
- **RAM:** 4GB mínimo (8GB recomendado)
- **Almacenamiento:** 2GB espacio libre
- **Procesador:** Dual-core 2.0GHz o superior

### 🖥️ **Sistemas Operativos Compatibles**
- **Windows:** 10/11 (64-bit)
- **macOS:** 10.15+ (Catalina o superior)
- **Linux:** Ubuntu 20.04+, CentOS 8+, Debian 11+

---

## 🛠️ **SOFTWARE REQUERIDO**

### 🔧 **Servidor Web Local**
Instalar **UNO** de los siguientes entornos:

#### **Opción 1: XAMPP (Recomendado para Windows)**
- **Versión:** 8.2.12 o superior
- **Incluye:** Apache, MySQL, PHP 8.2+, phpMyAdmin
- **Descarga:** [https://www.apachefriends.org/](https://www.apachefriends.org/)

#### **Opción 2: WAMP (Windows)**
- **Versión:** 3.3.0 o superior
- **Incluye:** Apache, MySQL, PHP 8.2+
- **Descarga:** [https://www.wampserver.com/](https://www.wampserver.com/)

#### **Opción 3: MAMP (macOS/Windows)**
- **Versión:** 6.7+ con PHP 8.2+
- **Descarga:** [https://www.mamp.info/](https://www.mamp.info/)

#### **Opción 4: Laravel Herd (Recomendado para macOS)**
- **Versión:** Última disponible
- **Descarga:** [https://herd.laravel.com/](https://herd.laravel.com/)

### 🐘 **PHP**
- **Versión:** 8.2 o superior (8.3 recomendado)
- **Extensiones requeridas:**
  ```
  ✅ php-openssl
  ✅ php-pdo
  ✅ php-mbstring
  ✅ php-tokenizer
  ✅ php-xml
  ✅ php-ctype
  ✅ php-json
  ✅ php-bcmath
  ✅ php-zip
  ✅ php-gd
  ✅ php-curl
  ✅ php-mysql (para MySQL)
  ✅ php-fileinfo
  ```

### 🗄️ **Base de Datos**
- **MySQL:** 8.0+ o **MariaDB:** 10.6+
- **Configuración mínima:**
  - Modo SQL estricto habilitado
  - Charset: utf8mb4
  - Collation: utf8mb4_unicode_ci

### 📦 **Composer (Gestor de dependencias PHP)**
- **Versión:** 2.5.0 o superior
- **Descarga:** [https://getcomposer.org/](https://getcomposer.org/)
- **Instalación global requerida**

### 🟢 **Node.js y NPM**
- **Node.js:** 18.0+ (20.x recomendado)
- **NPM:** 9.0+ (incluido con Node.js)
- **Descarga:** [https://nodejs.org/](https://nodejs.org/)

### 🎯 **Git (Opcional pero recomendado)**
- **Versión:** 2.30+
- **Descarga:** [https://git-scm.com/](https://git-scm.com/)

---

## 📚 **DEPENDENCIAS DEL PROYECTO**

### 🔙 **Backend (PHP/Laravel)**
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

### 🎨 **Frontend (Node.js/Vite)**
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

---

## 🚀 **GUÍA DE INSTALACIÓN PASO A PASO**

### 📥 **1. Preparar el Entorno**

#### **Windows (XAMPP)**
```bash
# 1. Descargar e instalar XAMPP
# 2. Iniciar Apache y MySQL desde el panel de XAMPP
# 3. Verificar que PHP esté en el PATH del sistema
php --version
```

#### **macOS (Herd)**
```bash
# 1. Descargar e instalar Laravel Herd
# 2. Herd configurará automáticamente PHP, MySQL y Nginx
herd --version
```

### 🔧 **2. Instalar Composer**
```bash
# Verificar instalación
composer --version

# Si no está instalado, descargar desde getcomposer.org
# Para Windows: Composer-Setup.exe
# Para macOS/Linux: usar el script de instalación
```

### 🟢 **3. Instalar Node.js**
```bash
# Verificar instalación
node --version
npm --version

# Descargar desde nodejs.org si no está instalado
```

### 📂 **4. Obtener el Proyecto**

#### **Opción A: Desde repositorio Git**
```bash
# Clonar el repositorio
git clone [URL_DEL_REPOSITORIO] ANAPO-main
cd ANAPO-main
```

#### **Opción B: Desde archivo ZIP**
```bash
# Descomprimir el archivo en la carpeta del servidor web
# Ejemplo para XAMPP: C:\xampp\htdocs\ANAPO-main
```

### ⚙️ **5. Configurar el Proyecto**

#### **Instalar dependencias PHP**
```bash
cd ANAPO-main
composer install
```

#### **Instalar dependencias Node.js**
```bash
npm install
```

#### **Configurar archivo de entorno**
```bash
# Copiar archivo de configuración
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```

### 🗄️ **6. Configurar Base de Datos**

#### **Crear base de datos MySQL**
```sql
-- Acceder a phpMyAdmin o MySQL CLI
CREATE DATABASE saauanapo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### **Configurar .env**
```env
# Editar archivo .env
APP_NAME=ANAPO
APP_ENV=local
APP_KEY=[GENERADA_AUTOMATICAMENTE]
APP_DEBUG=true
APP_URL=http://localhost/ANAPO-main

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saauanapo
DB_USERNAME=root
DB_PASSWORD=
```

#### **Ejecutar migraciones y seeders**
```bash
# Ejecutar migraciones
php artisan migrate

# Crear usuario root con permisos
php artisan db:seed --class=UserTableSeeder
```

### 🎨 **7. Compilar Assets Frontend**
```bash
# Para desarrollo (con watch)
npm run dev

# Para producción
npm run build
```

### 🚀 **8. Iniciar el Servidor**

#### **Opción A: Servidor integrado de Laravel**
```bash
php artisan serve
# Acceder a: http://localhost:8000
```

#### **Opción B: Servidor web local (XAMPP/WAMP)**
```bash
# Acceder a: http://localhost/ANAPO-main
```

---

## 🔐 **CREDENCIALES INICIALES**

### 👤 **Usuario Administrador**
- **Email:** `admin@gmail.com`
- **Password:** `12345678`
- **Rol:** root (acceso completo)

---

## 🔧 **CONFIGURACIÓN ADICIONAL**

### 📁 **Permisos de Carpetas (Linux/macOS)**
```bash
# Dar permisos de escritura
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Cambiar propietario (opcional)
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

### 🔄 **Cache y Optimización**
```bash
# Limpiar y optimizar cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 📧 **Configuración de Email (Opcional)**
```env
# Para emails reales (configurar en .env)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu_email@gmail.com
MAIL_PASSWORD=tu_password
MAIL_ENCRYPTION=tls
```

---

## 🛠️ **COMANDOS ÚTILES DE DESARROLLO**

### 🔍 **Diagnóstico del Sistema**
```bash
# Verificar requisitos
php artisan about

# Verificar configuración
php artisan config:show

# Ver rutas disponibles
php artisan route:list

# Verificar permisos
php artisan permission:show
```

### 🗄️ **Base de Datos**
```bash
# Refrescar migraciones (⚠️ ELIMINA DATOS)
php artisan migrate:fresh --seed

# Backup de base de datos
mysqldump -u root -p saauanapo > backup.sql
```

### 🎨 **Frontend**
```bash
# Desarrollo con hot reload
npm run dev

# Producción optimizada
npm run build

# Verificar dependencias
npm audit
```

---

## 🚨 **SOLUCIÓN DE PROBLEMAS COMUNES**

### ❌ **Error: "Class not found"**
```bash
# Regenerar autoload
composer dump-autoload
```

### ❌ **Error: "Permission denied"**
```bash
# Windows: Ejecutar como administrador
# Linux/macOS: Verificar permisos de storage/
chmod -R 775 storage bootstrap/cache
```

### ❌ **Error: "Key not found"**
```bash
# Regenerar clave de aplicación
php artisan key:generate
```

### ❌ **Error: "Connection refused" (Base de datos)**
```bash
# Verificar que MySQL esté corriendo
# Verificar credenciales en .env
# Verificar que la base de datos existe
```

### ❌ **Error: "Vite not found"**
```bash
# Reinstalar dependencias de Node
rm -rf node_modules package-lock.json
npm install
```

---

## 📊 **VERIFICACIÓN DE INSTALACIÓN**

### ✅ **Checklist Final**
- [ ] PHP 8.2+ instalado y funcionando
- [ ] Composer instalado globalmente
- [ ] Node.js 18+ y NPM funcionando
- [ ] MySQL/MariaDB corriendo
- [ ] Base de datos `saauanapo` creada
- [ ] Dependencias PHP instaladas (`vendor/` existe)
- [ ] Dependencias Node instaladas (`node_modules/` existe)
- [ ] Archivo `.env` configurado correctamente
- [ ] Migraciones ejecutadas exitosamente
- [ ] Usuario root creado
- [ ] Assets compilados
- [ ] Servidor web funcionando
- [ ] Login exitoso con credenciales de administrador

### 🔗 **URLs de Verificación**
```
✅ Página principal: http://localhost/ANAPO-main
✅ Login: http://localhost/ANAPO-main/login
✅ Dashboard: http://localhost/ANAPO-main/dashboard
✅ Reglamentos: http://localhost/ANAPO-main/reglamento
```

---

## 📞 **SOPORTE TÉCNICO**

### 🔧 **Información del Sistema**
- **Framework:** Laravel 12.x
- **PHP:** 8.2+
- **Base de datos:** MySQL 8.0+
- **Frontend:** Vite + TailwindCSS + Livewire
- **Autenticación:** Laravel Jetstream + Fortify

### 📝 **Logs del Sistema**
```bash
# Ver logs en tiempo real
php artisan pail

# Ver logs específicos
tail -f storage/logs/laravel.log

# Debug web: http://localhost/ANAPO-main/debug/logs
```

---

**📅 Documento generado:** 18 de Septiembre 2025
**🔧 Versión del proyecto:** ANAPO v1.0
**🗄️ Base de datos:** MySQL (saauanapo)

---

*Este documento contiene todos los requisitos y pasos necesarios para instalar y configurar el proyecto ANAPO correctamente en cualquier entorno de desarrollo.*