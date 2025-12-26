<?php
// procesar_login.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$correo = trim($_POST['correo'] ?? '');
$password = $_POST['password'] ?? '';

if ($correo === '' || $password === '') {
    header("Location: index.php?error=login_campos_vacios");
    exit;
}

$archivo = 'usuarios.json';
if (!file_exists($archivo) || filesize($archivo) === 0) {
    header("Location: index.php?error=no_usuarios");
    exit;
}

$contenido = file_get_contents($archivo);
$usuarios = json_decode($contenido, true) ?? [];

$encontrado = null;
foreach ($usuarios as $u) {
    if (isset($u['correo']) && strcasecmp($u['correo'], $correo) === 0) {
        $encontrado = $u;
        break;
    }
}

if (!$encontrado) {
    header("Location: index.php?error=credenciales");
    exit;
}

// verificar password
if (!password_verify($password, $encontrado['password'])) {
    header("Location: index.php?error=credenciales");
    exit;
}

// login exitoso — guardar sesión (sin la contraseña)
$_SESSION['usuario'] = [
    'nombre' => $encontrado['nombre'],
    'apellido' => $encontrado['apellido'],
    'correo' => $encontrado['correo'],
    'rol' => $encontrado['rol']
];

// redirigir según rol
if ($encontrado['rol'] === 'Admin') {
    header("Location: admin.php");
    exit;
} else {
    header("Location: usuario.php");
    exit;
}
