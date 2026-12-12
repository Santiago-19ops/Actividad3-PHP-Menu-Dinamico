<?php
// Ejecutar una sola vez desde el navegador y eliminar este archivo al terminar.
$host='localhost'; $usuario='root'; $clave='';
try {
 $pdo=new PDO("mysql:host=$host;charset=utf8mb4",$usuario,$clave,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $pdo->exec("CREATE DATABASE IF NOT EXISTS menu_dinamico CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
 $pdo->exec("USE menu_dinamico");
 $pdo->exec("CREATE TABLE IF NOT EXISTS roles (id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(40) NOT NULL UNIQUE)");
 $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY,usuario VARCHAR(50) NOT NULL UNIQUE,clave VARCHAR(255) NOT NULL,rol_id INT NOT NULL,activo TINYINT(1) NOT NULL DEFAULT 1,FOREIGN KEY(rol_id) REFERENCES roles(id))");
 $pdo->exec("CREATE TABLE IF NOT EXISTS menus (id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(60) NOT NULL,url VARCHAR(100) NOT NULL,padre_id INT NULL,orden INT NOT NULL DEFAULT 1,activo TINYINT(1) NOT NULL DEFAULT 1,FOREIGN KEY(padre_id) REFERENCES menus(id))");
 $pdo->exec("CREATE TABLE IF NOT EXISTS permisos (id INT AUTO_INCREMENT PRIMARY KEY,rol_id INT NOT NULL,menu_id INT NOT NULL,FOREIGN KEY(rol_id) REFERENCES roles(id),FOREIGN KEY(menu_id) REFERENCES menus(id),UNIQUE KEY permiso_unico(rol_id,menu_id))");
 $pdo->exec("INSERT IGNORE INTO roles(id,nombre) VALUES(1,'Administrador'),(2,'Usuario')");
 $q=$pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE usuario=?'); $q->execute(['admin']);
 if (!$q->fetchColumn()) { $s=$pdo->prepare('INSERT INTO usuarios(usuario,clave,rol_id) VALUES(?,?,?)'); $s->execute(['admin',password_hash('Admin123*',PASSWORD_DEFAULT),1]); $s->execute(['usuario',password_hash('Usuario123*',PASSWORD_DEFAULT),2]); }
 $pdo->exec("INSERT IGNORE INTO menus(id,nombre,url,padre_id,orden) VALUES(1,'Inicio','index.php',NULL,1),(2,'Administración','',NULL,2),(3,'Usuarios','usuarios.php',2,3),(4,'Reportes','reportes.php',NULL,4)");
 $pdo->exec("INSERT IGNORE INTO permisos(rol_id,menu_id) VALUES(1,1),(1,2),(1,3),(1,4),(2,1),(2,4)");
 echo '<h2>Instalación completada.</h2><p>Administrador: admin / Admin123*</p><p>Usuario: usuario / Usuario123*</p><p>Elimine instalar.php y abra <a href="public/login.php">el inicio de sesión</a>.</p>';
} catch (PDOException $e) { echo 'Error durante la instalación: '.htmlspecialchars($e->getMessage()); }
?>
