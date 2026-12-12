<?php
session_start();
require_once __DIR__ . '/../datos/consultas.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['usuario'] ?? ''); $clave = $_POST['clave'] ?? '';
    $registro = buscarUsuario($conexion, $nombre);
    if ($registro && password_verify($clave, $registro['clave'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $registro['usuario']; $_SESSION['rol_id'] = (int)$registro['rol_id']; $_SESSION['rol'] = $registro['rol'];
        header('Location: index.php'); exit;
    } else { $error = 'Usuario o contraseña incorrectos.'; }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Iniciar sesión</title><link rel="stylesheet" href="estilos.css"></head><body><main class="login"><h1>Iniciar sesión</h1><p>Ingrese sus credenciales para acceder al menú.</p><?php if ($error) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?><form method="post"><label>Usuario</label><input name="usuario" required><label>Contraseña</label><input type="password" name="clave" required><button>Ingresar</button></form><small>Demo: admin / Admin123* | usuario / Usuario123*</small></main></body></html>
