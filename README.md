# Tarea 03 - Menú dinámico PHP (2 capas)

Sistema de ejemplo académico con **PHP + MySQL**, inicio de sesión y permisos por rol. La arquitectura separa presentación (`public/`) y acceso a datos (`datos/`), formando las dos capas solicitadas.

## Requisitos
- XAMPP (Apache, PHP 8.1+ y MySQL/MariaDB) o entorno equivalente.
- Navegador y phpMyAdmin.

## Instalación
1. Extraiga `actividad3_php_menu` dentro de `C:\xampp\htdocs\`.
2. Inicie Apache y MySQL desde XAMPP.
3. Abra `http://localhost/actividad3_php_menu/instalar.php` una sola vez.
4. El instalador crea la base `menu_dinamico` y sus tablas, registra roles, menú y dos usuarios de demostración.
5. Ingrese en `http://localhost/actividad3_php_menu/public/login.php`.
6. **Administrador:** `admin` / `Admin123*`.
   **Usuario:** `usuario` / `Usuario123*`.
7. Por seguridad, elimine `instalar.php` después de instalar.

Si MySQL usa usuario/clave diferente, edite `datos/conexion.php`.

## Capas
- **Presentación:** `public/` (formularios, páginas y navegación).
- **Datos:** `datos/` (conexión PDO y consultas).

## Permisos
El administrador ve Inicio, Usuarios y Reportes. El usuario normal ve Inicio y Reportes. El menú se consulta desde MySQL y se filtra por el rol autenticado. Las páginas también comprueban el permiso en el servidor; ocultar un enlace no es la única protección.

## Estructura
- `public/login.php`, `public/index.php`, `public/usuarios.php`, `public/reportes.php`, `public/logout.php`
- `datos/conexion.php`, `datos/consultas.php`
- `sql/estructura.sql`

Es una demostración para la tarea, no un sistema listo para producción. Cambie las contraseñas de ejemplo y configure HTTPS antes de cualquier uso real.
