<?php
// procesar_registro.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registro.php");
    exit;
}

// Capturar y sanitizar
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$password = $_POST['password'] ?? '';
$confirmar = $_POST['confirmar_password'] ?? '';
$rol = $_POST['rol'] ?? '';
$clave_admin = $_POST['clave_admin'] ?? '';

// Validaciones servidor
if ($nombre === '' || $apellido === '' || $correo === '' || $password === '' || $confirmar === '' || $rol === '') {
    header("Location: registro.php?error=campos_vacios");
    exit;
}

// validar email
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: registro.php?error=email_invalido");
    exit;
}

// contraseñas
if ($password !== $confirmar) {
    header("Location: registro.php?error=contrasenas_no_coinciden");
    exit;
}

if (strlen($password) < 6) {
    header("Location: registro.php?error=contrasenas_no_coinciden");
    exit;
}

// Si rol admin, validar clave
if ($rol === 'Admin') {
    if ($clave_admin !== '141410') {
        header("Location: registro.php?error=clave_admin_invalida");
        exit;
    }
}

// Leer usuarios.json (si existe)
$archivo = 'usuarios.json';
$usuarios = [];

if (file_exists($archivo) && filesize($archivo) > 0) {
    $contenido = @file_get_contents($archivo);
    $usuarios = json_decode($contenido, true);
    if (!is_array($usuarios)) { $usuarios = []; }
}

// Verificar correo duplicado (case-insensitive)
foreach ($usuarios as $u) {
    if (isset($u['correo']) && strcasecmp($u['correo'], $correo) === 0) {
        header("Location: registro.php?error=correo_existente");
        exit;
    }
}

// Hashear contraseña
$hash = password_hash($password, PASSWORD_DEFAULT);

// Crear nuevo usuario
$nuevo = [
    'nombre' => $nombre,
    'apellido' => $apellido,
    'correo' => $correo,
    'password' => $hash,
    'rol' => ($rol === 'Admin' ? 'Admin' : 'Usuario'),
    'fecha_registro' => date('Y-m-d H:i:s')
];

$usuarios[] = $nuevo;

// Guardar JSON (crear archivo si no existe)
if (file_put_contents($archivo, json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
    // fallo guardando
    header("Location: registro.php?error=error_guardar");
    exit;
}

// Éxito -> ir al login con parámetro para mostrar alerta
header("Location: index.php?registro=ok");
exit;
