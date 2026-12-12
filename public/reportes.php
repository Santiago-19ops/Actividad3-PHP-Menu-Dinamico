<?php
require_once __DIR__ . '/funciones.php'; exigirPermiso($conexion, 'reportes.php'); cabecera('Reportes', $conexion);
$total = $conexion->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
echo '<section class="tarjeta"><h3>Reporte general</h3><p>Total de usuarios registrados: <strong>'.(int)$total.'</strong></p><p>Este contenido es visible para los roles que tienen permiso.</p></section>'; pie();
