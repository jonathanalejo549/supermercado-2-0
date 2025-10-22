<?php
// --- MODO DESARROLLO (opcional): PANEL DE AUTLOGIN ---
// El autologin solo se activa si existe el archivo de control allow_dev_bypass
$bypassFile = __DIR__ . DIRECTORY_SEPARATOR . 'allow_dev_bypass';

// Si el archivo de bypass existe y el cliente está en localhost, procesamos el POST del panel dev
if (file_exists($bypassFile) && isset($_SERVER['REMOTE_ADDR']) && in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dev_usuario']) && isset($_POST['dev_rol'])) {
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    $_SESSION['usuario'] = trim($_POST['dev_usuario']);
    $_SESSION['rol'] = trim($_POST['dev_rol']);
    header('Location: dashboard.php');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Supermercado Fénix</title>
  <link rel="stylesheet" href="css/estilos.css">
  </head>
<body>
<div class="contenedor">
  <h1>🛒 Supermercado Fénix</h1>
  <p class="subtitulo">Calidad y frescura a tu alcance</p>
  <form action="validar_login.php" method="POST" class="login-box">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Ingresar</button>
  </form>
  <?php if (file_exists($bypassFile) && isset($_SERVER['REMOTE_ADDR']) && in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])): ?>
    <div class="login-box" style="margin-top:20px;">
      <h3>Modo dev - autologin</h3>
      <form method="POST">
        <input type="text" name="dev_usuario" placeholder="Usuario dev" value="dev" required>
        <select name="dev_rol">
          <option value="admin">admin</option>
          <option value="vendedor">vendedor</option>
          <option value="cliente">cliente</option>
        </select>
        <button type="submit">Autologin</button>
      </form>
    </div>
  <?php endif; ?>
</div>
<script src="js/scripts.js"></script>
</body>
</html>
