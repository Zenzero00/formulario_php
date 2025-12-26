<?php
// registro.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro - Sign Up</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="page">
    <div class="half-left">
      <img src="https://images.unsplash.com/photo-1542744095-291d1f67b221?w=1200&q=80&auto=format&fit=crop" alt="Imagen">
    </div>

    <div class="half-right">
      <div class="card">
        <h3 style="margin:0 0 12px 0; text-align:center;">Registro de Usuario</h3>

        <form id="formRegistro" action="procesar_registro.php" method="POST" class="form" novalidate>
          <label>Nombre</label>
          <input type="text" name="nombre" required>

          <label>Apellido</label>
          <input type="text" name="apellido" required>

          <label>Correo electrónico</label>
          <input type="email" name="correo" required>

          <label>Contraseña</label>
          <input type="password" name="password" required minlength="6">

          <label>Confirmar contraseña</label>
          <input type="password" name="confirmar_password" required minlength="6">

          <label>Rol</label>
          <select name="rol" id="rolSelect" required>
            <option value="">Seleccionar...</option>
            <option value="Usuario">Usuario</option>
            <option value="Admin">Administrador</option>
          </select>

          <div id="claveAdminCont" style="display:none;">
            <label>Clave de autorización (Admin)</label>
            <input type="password" name="clave_admin" placeholder="Introduce la clave si seleccionas Admin">
          </div>

          <button type="submit" class="submit">Registrar</button>
        </form>

        <p style="text-align:center; margin-top:12px;">¿Ya tienes cuenta? <a href="index.php">Ir a Login</a></p>
      </div>
    </div>
  </div>

<script>
// Mostrar campo clave admin solo si selecciona Admin
document.getElementById('rolSelect').addEventListener('change', function(){
  const cont = document.getElementById('claveAdminCont');
  cont.style.display = this.value === 'Admin' ? 'block' : 'none';
});

// Interceptar submit para validación front y mostrar SweetAlert si hay errores del lado cliente
document.getElementById('formRegistro').addEventListener('submit', function(e){
  // Prevent default to allow custom alerts; if all OK, submit normally
  const form = e.target;
  const nombre = form.nombre.value.trim();
  const apellido = form.apellido.value.trim();
  const correo = form.correo.value.trim();
  const pass = form.password.value;
  const pass2 = form.confirmar_password.value;
  const rol = form.rol.value;

  if (!nombre || !apellido || !correo || !pass || !pass2 || !rol) {
    e.preventDefault();
    Swal.fire({ icon:'error', title:'Campos incompletos', text:'Por favor completa todos los campos.' });
    return;
  }

  // Validar email
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!re.test(correo)) {
    e.preventDefault();
    Swal.fire({ icon:'error', title:'Correo inválido', text:'Introduce una dirección de correo válida.' });
    return;
  }

  if (pass.length < 6) {
    e.preventDefault();
    Swal.fire({ icon:'error', title:'Contraseña débil', text:'La contraseña debe tener al menos 6 caracteres.' });
    return;
  }

  if (pass !== pass2) {
    e.preventDefault();
    Swal.fire({ icon:'error', title:'Contraseñas no coinciden', text:'Verifica que las contraseñas coincidan.' });
    return;
  }

  if (rol === 'Admin') {
    const clave = form.clave_admin.value || '';
    if (clave !== '141410') {
      e.preventDefault();
      Swal.fire({ icon:'error', title:'Clave admin incorrecta', text:'La clave para registrar administradores es incorrecta.' });
      return;
    }
  }

  // Si llega aquí, se envía el formulario y el servidor hará validaciones finales
});
</script>

<!-- Mostrar errores enviados desde procesar_registro.php -->
<script>
(function(){
  const params = new URLSearchParams(window.location.search);
  if (params.get('error')) {
    const cod = params.get('error');
    const map = {
      'campos_vacios': 'Completa todos los campos.',
      'contrasenas_no_coinciden': 'Las contraseñas no coinciden.',
      'clave_admin_invalida': 'Clave para Admin incorrecta.',
      'correo_existente': 'Ese correo ya está registrado.',
      'email_invalido': 'Correo inválido.'
    };
    const text = map[cod] || 'Ocurrió un error.';
    Swal.fire({ icon:'error', title:'Error', text });
    // limpiar querystring visualmente
    window.history.replaceState({}, document.title, window.location.pathname);
  }
})();
</script>
</body>
</html>
