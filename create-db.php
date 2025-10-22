<?php
// ⚠️ ELIMINAR DESPUÉS DE USAR
// Archivo temporal para crear base de datos

$host = 'localhost';  // Cambiar si es diferente
$root_user = 'root';  // Usuario root de MySQL
$root_pass = '';      // Contraseña de root (puede estar vacía)

$db_name = 'anapo_sistema';
$db_user = 'anapo_user';
$db_pass = 'tu_password_segura';

try {
    // Conectar como root
    $pdo = new PDO("mysql:host=$host", $root_user, $root_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear base de datos
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de datos '$db_name' creada<br>";

    // Crear usuario
    $pdo->exec("CREATE USER IF NOT EXISTS '$db_user'@'localhost' IDENTIFIED BY '$db_pass'");
    echo "✅ Usuario '$db_user' creado<br>";

    // Dar permisos
    $pdo->exec("GRANT ALL PRIVILEGES ON `$db_name`.* TO '$db_user'@'localhost'");
    $pdo->exec("FLUSH PRIVILEGES");
    echo "✅ Permisos asignados<br>";

    echo "<hr><strong>Datos para tu .env:</strong><br>";
    echo "DB_HOST=localhost<br>";
    echo "DB_DATABASE=$db_name<br>";
    echo "DB_USERNAME=$db_user<br>";
    echo "DB_PASSWORD=$db_pass<br>";

} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>