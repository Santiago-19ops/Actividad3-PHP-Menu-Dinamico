<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../datos/consultas.php';
function exigirSesion() {
    if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }
}
function exigirPermiso($conexion, $url) {
    exigirSesion();
    if (!tienePermiso($conexion, $_SESSION['rol_id'], $url)) { http_response_code(403); die('No tiene permiso para ingresar a esta página. <a href="index.php">Volver</a>'); }
}
function mostrarMenu($conexion) {
    $menus = obtenerMenu($conexion, $_SESSION['rol_id']);
    echo '<nav class="menu">';
    foreach ($menus as $m) {
        if ($m['padre_id'] === null) {
            echo '<a href="' . htmlspecialchars($m['url']) . '">' . htmlspecialchars($m['nombre']) . '</a>';
            foreach ($menus as $hijo) {
                if ((int)$hijo['padre_id'] === (int)$m['id']) echo '<a class="hijo" href="' . htmlspecialchars($hijo['url']) . '">↳ ' . htmlspecialchars($hijo['nombre']) . '</a>';
            }
        }
    }
    echo '<a href="logout.php">Cerrar sesión</a></nav>';
}
function cabecera($titulo, $conexion) {
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . htmlspecialchars($titulo) . '</title><link rel="stylesheet" href="estilos.css"></head><body><header><h1>Menú dinámico - PHP</h1><p>Usuario: ' . htmlspecialchars($_SESSION['usuario']) . ' | Rol: ' . htmlspecialchars($_SESSION['rol']) . '</p></header>';
    mostrarMenu($conexion); echo '<main><h2>' . htmlspecialchars($titulo) . '</h2>';
}
function pie() { echo '</main><footer>Actividad 03 - Programación PHP en dos capas</footer></body></html>'; }
