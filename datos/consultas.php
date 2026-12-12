<?php
require_once __DIR__ . '/conexion.php';
function buscarUsuario($conexion, $nombre) {
    $sql = "SELECT u.id, u.usuario, u.clave, u.rol_id, r.nombre AS rol FROM usuarios u INNER JOIN roles r ON r.id=u.rol_id WHERE u.usuario=? AND u.activo=1";
    $consulta = $conexion->prepare($sql); $consulta->execute([$nombre]); return $consulta->fetch();
}
function obtenerMenu($conexion, $rolId) {
    $sql = "SELECT m.id, m.nombre, m.url, m.padre_id FROM menus m INNER JOIN permisos p ON p.menu_id=m.id WHERE p.rol_id=? AND m.activo=1 ORDER BY m.orden";
    $consulta = $conexion->prepare($sql); $consulta->execute([$rolId]); return $consulta->fetchAll();
}
function tienePermiso($conexion, $rolId, $url) {
    $sql = "SELECT COUNT(*) FROM menus m INNER JOIN permisos p ON p.menu_id=m.id WHERE p.rol_id=? AND m.url=? AND m.activo=1";
    $consulta = $conexion->prepare($sql); $consulta->execute([$rolId, $url]); return $consulta->fetchColumn() > 0;
}
