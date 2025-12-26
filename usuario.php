<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'Usuario') {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>Swal.fire({icon:'error', title:'Acceso denegado', text:'Sección solo para usuarios.'}).then(()=> window.location='index.php');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Bienvenido Usuario</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .media { text-align:center; margin-top:40px; }
    .logout { position:absolute; right:20px; top:20px; background:#e74c3c; color:#fff; padding:8px 12px; border-radius:6px; text-decoration:none; }
  </style>
</head>
<body>
  <a href="logout.php" class="logout">Cerrar sesión</a>

  <div style="max-width:1000px;margin:40px auto;text-align:center;">
    <h1>¡Bienvenido, <?=htmlspecialchars($_SESSION['usuario']['nombre'])?>!</h1>
    <p>Contenido exclusivo para usuarios normales.</p>

    <div class="media">
      <!-- Imagen por defecto (cámbiala por tu propia imagen o útiliza video) -->
      <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1200&q=80&auto=format&fit=crop" alt="Contenido para usuario" style="max-width:80%;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.08);">
      <!-- Si prefieres usar video, reemplaza por:
      <video controls width="80%">
        <source src="ruta/a/tu/video.mp4" type="video/mp4">
      </video>
      -->
    </div>
  </div>
</body>
</html>
