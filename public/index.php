<?php
require_once __DIR__ . '/funciones.php'; exigirSesion(); cabecera('Página principal', $conexion);
echo '<section class="tarjeta"><h3>Bienvenido al sistema</h3><p>Este menú se carga desde MySQL y muestra únicamente las opciones autorizadas para su rol.</p><p>La aplicación está organizada en dos capas: presentación y acceso a datos.</p></section>';
pie();
