<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'Admin') {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>Swal.fire({icon:'error', title:'Acceso denegado', text:'Solo Admins pueden entrar.'}).then(()=> window.location='index.php');</script>";
    exit;
}

$archivo = 'usuarios.json';
$usuarios = [];
if (file_exists($archivo) && filesize($archivo) > 0) {
    $usuarios = json_decode(file_get_contents($archivo), true) ?? [];
}

$admins = array_filter($usuarios, fn($u)=>isset($u['rol']) && $u['rol'] === 'Admin');
$normales = array_filter($usuarios, fn($u)=>isset($u['rol']) && $u['rol'] === 'Usuario');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel Admin</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .table { width:90%; margin:18px auto; border-collapse:collapse; }
    .table th, .table td { border:1px solid #e6e9ef; padding:10px; text-align:left; }
    .table th { background:#0d6efd; color:#fff; }
    .top-bar { display:flex; justify-content:space-between; align-items:center; padding:20px; }
    .logout { background:#e74c3c; color:#fff; padding:8px 12px; border-radius:6px; text-decoration:none; }
  </style>
</head>
<body>
  <div style="max-width:1100px;margin:20px auto;">
    <div class="top-bar">
      <h2>Panel de Administración — Bienvenido <?=htmlspecialchars($_SESSION['usuario']['nombre'])?></h2>
      <div>
        <a href="logout.php" class="logout">Cerrar sesión</a>
      </div>
    </div>

    <h3 style="margin-left:20px;">Administradores</h3>
    <table class="table">
      <thead><tr><th>Nombre</th><th>Apellido</th><th>Correo</th><th>Fecha registro</th></tr></thead>
      <tbody>
      <?php if (empty($admins)): ?>
        <tr><td colspan="4">No hay administradores registrados.</td></tr>
      <?php else: foreach ($admins as $a): ?>
        <tr>
          <td><?=htmlspecialchars($a['nombre'])?></td>
          <td><?=htmlspecialchars($a['apellido'])?></td>
          <td><?=htmlspecialchars($a['correo'])?></td>
          <td><?=htmlspecialchars($a['fecha_registro'] ?? '')?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>

    <h3 style="margin-left:20px;">Usuarios normales</h3>
    <table class="table">
      <thead><tr><th>Nombre</th><th>Apellido</th><th>Correo</th><th>Fecha registro</th></tr></thead>
      <tbody>
      <?php if (empty($normales)): ?>
        <tr><td colspan="4">No hay usuarios registrados.</td></tr>
      <?php else: foreach ($normales as $u): ?>
        <tr>
          <td><?=htmlspecialchars($u['nombre'])?></td>
          <td><?=htmlspecialchars($u['apellido'])?></td>
          <td><?=htmlspecialchars($u['correo'])?></td>
          <td><?=htmlspecialchars($u['fecha_registro'] ?? '')?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
