<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login / Sign Up</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="page">
    <div class="half-left">
      <!-- Imagen cualquiera, cámbiala si quieres -->
      <img src="https://images.unsplash.com/photo-1542744095-291d1f67b221?w=1200&q=80&auto=format&fit=crop" alt="Imagen">
    </div>

    <div class="half-right">
      <div class="card">
        <!-- Dos botones grandes -->
        <button id="btnLogin" class="big-btn btn-login">Login</button>
        <button id="btnSignUp" class="big-btn btn-signup" onclick="location.href='registro.php'">Sign Up</button>

        <!-- Contenedor del formulario de login (oculto por defecto) -->
        <div id="loginForm" class="form" style="display:none; margin-top:8px;">
          <form action="procesar_login.php" method="POST" id="formLogin">
            <label for="correo">Correo electrónico</label>
            <input id="correo" name="correo" type="email" placeholder="tucorreo@ejemplo.com" required>

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" placeholder="Contraseña" required>

            <button type="submit" class="submit">Ingresar</button>
          </form>
        </div>

      </div>
    </div>
  </div>

<script>
// Mostrar / ocultar el login al presionar el botón Login
document.getElementById('btnLogin').addEventListener('click', function() {
  const f = document.getElementById('loginForm');
  f.style.display = f.style.display === 'none' ? 'block' : 'none';
});

// Mostrar SweetAlert si hay parámetros en la URL (registro ok o errores desde procesadores)
(function() {
  const params = new URLSearchParams(window.location.search);

  if (params.get('registro') === 'ok') {
    Swal.fire({
      title: 'Registro exitoso',
      text: 'Tu cuenta fue creada correctamente.',
      icon: 'success',
      confirmButtonText: 'Continuar'
    }).then(() => {
      // dejar en la pantalla de login (ya estamos en login)
      window.history.replaceState({}, document.title, window.location.pathname);
    });
  }

  if (params.get('error')) {
    const cod = params.get('error');
    const map = {
      'campos_vacios': 'Por favor completa todos los campos.',
      'credenciales': 'Correo o contraseña incorrectos.',
      'no_usuarios': 'No hay usuarios registrados.',
      'login_campos_vacios': 'Completa correo y contraseña.'
    };
    const text = map[cod] || 'Ocurrió un error.';
    Swal.fire({ icon: 'error', title: 'Error', text });
    window.history.replaceState({}, document.title, window.location.pathname);
  }
})();
</script>
</body>
</html>
