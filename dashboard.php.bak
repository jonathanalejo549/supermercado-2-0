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
  <h1>Bienvenido, <?= $_SESSION['usuario']; ?> 👋</h1>
  <p>Rol: <?= $_SESSION['rol']; ?></p>
  <a href="crud_productos.php" class="boton">🛍️ Gestionar Productos</a>
  <a href="index.php" class="boton-cancelar">Cerrar sesión</a>
</div>
</body>
</html>

