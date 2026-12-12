<?php
require_once __DIR__ . '/funciones.php'; exigirPermiso($conexion, 'usuarios.php'); cabecera('Administración de usuarios', $conexion);
$usuarios = $conexion->query('SELECT u.usuario, r.nombre AS rol, u.activo FROM usuarios u INNER JOIN roles r ON r.id=u.rol_id ORDER BY u.id')->fetchAll();
echo '<table><tr><th>Usuario</th><th>Rol</th><th>Estado</th></tr>';
foreach ($usuarios as $u) echo '<tr><td>'.htmlspecialchars($u['usuario']).'</td><td>'.htmlspecialchars($u['rol']).'</td><td>'.($u['activo'] ? 'Activo' : 'Inactivo').'</td></tr>';
echo '</table><p>Esta opción está disponible solo para el administrador.</p>'; pie();
