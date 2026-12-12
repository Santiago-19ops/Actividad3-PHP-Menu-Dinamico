<?php
$host = 'localhost';
$base = 'menu_dinamico';
$usuario = 'root';
$clave = '';
try {
    $conexion = new PDO("mysql:host=$host;dbname=$base;charset=utf8mb4", $usuario, $clave);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Error de conexión a la base de datos. Revise datos/conexion.php y ejecute instalar.php.');
}
