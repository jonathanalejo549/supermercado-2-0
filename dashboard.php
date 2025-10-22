<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Administración</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="contenedor">
  <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']); ?> 👋</h1>
  <p>Rol: <?= htmlspecialchars($_SESSION['rol']); ?></p>
  <?php if (in_array($_SESSION['rol'], ['admin','vendedor','empleado'])): ?>
    <a href="crud_productos.php" class="boton">🛍️ Gestionar Productos</a>
    <a href="users.php" class="boton">👥 Gestionar Usuarios</a>
  <?php endif; ?>
  <?php if ($_SESSION['rol'] === 'cliente'): ?>
    <a href="tienda.php" class="boton">🛒 Ir a la tienda</a>
    <a href="carrito.php" class="boton">Ver carrito</a>
  <?php endif; ?>
  <a href="logout.php" class="boton-cancelar">Cerrar sesión</a>
</div>
</body>
</html>

